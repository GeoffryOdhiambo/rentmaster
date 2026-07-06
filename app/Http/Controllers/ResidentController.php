<?php

namespace App\Http\Controllers;

use App\Imports\ResidentsImport;
use App\Models\EstateProperty;
use App\Models\PropertyUnit;
use App\Models\Resident;
use App\Models\ResidentCategory;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ResidentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $business = BusinessContext::get() ?? auth()->user()?->business;

        $data = $request->validate([
            'resident_category_id' => [
                'nullable',
                Rule::when(
                    $request->query('resident_category_id') === 'uncategorized',
                    ['in:uncategorized'],
                    [
                        Rule::exists('resident_categories', 'id')
                            ->when($business, fn ($rule) => $rule->where(fn ($query) => $query->where('business_id', $business->id))),
                    ],
                ),
            ],
            'property_id' => [
                'nullable',
                Rule::exists('properties', 'id')
                    ->when($business, fn ($rule) => $rule->where(fn ($query) => $query->where('business_id', $business->id))),
            ],
            'property_unit_id' => [
                'nullable',
                Rule::exists('property_units', 'id')
                    ->when($business, fn ($rule) => $rule->where(fn ($query) => $query->where('business_id', $business->id))),
            ],
        ]);

        $selectedCategoryId = $data['resident_category_id'] ?? null;
        $selectedPropertyId = $data['property_id'] ?? null;
        $selectedUnitId     = $data['property_unit_id'] ?? null;
        $personType         = $request->query('person_type'); // 'tenant' | 'resident' | null

        $residentQuery = Resident::query()->with(['category', 'unit.property']);
        if ($business) {
            $residentQuery->where('business_id', $business->id);
        }

        // Filter by person type: tenant = block property, resident = estate property
        if ($personType === 'tenant') {
            $residentQuery->whereHas('unit.property', fn ($q) => $q->where('property_type', 'block'));
        } elseif ($personType === 'resident') {
            $residentQuery->whereHas('unit.property', fn ($q) => $q->where('property_type', 'estate'));
        }

        $residents = $residentQuery
            ->when($selectedCategoryId === 'uncategorized', fn ($query) => $query->whereNull('resident_category_id'))
            ->when($selectedCategoryId && $selectedCategoryId !== 'uncategorized', fn ($query) => $query->where('resident_category_id', $selectedCategoryId))
            ->when($selectedPropertyId, fn ($query) => $query->whereHas('unit', fn ($unitQuery) => $unitQuery->where('property_id', $selectedPropertyId)))
            ->when($selectedUnitId, fn ($query) => $query->where('property_unit_id', $selectedUnitId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'like', '%' . $search . '%')
                          ->orWhere('mobile_number', 'like', '%' . $search . '%')
                          ->orWhere('alternative_phone', 'like', '%' . $search . '%')
                          ->orWhere('plot_number', 'like', '%' . $search . '%')
                          ->orWhere('email', 'like', '%' . $search . '%')
                          ->orWhere('id_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->get();

        // Page label driven by person_type or management mode
        $managementMode = $business?->management_mode ?? 'hybrid';
        $pageLabel = match(true) {
            $personType === 'tenant'   => 'Tenants',
            $personType === 'resident' => 'Residents',
            $managementMode === 'rental' => 'Tenants',
            default => 'Residents',
        };

        // Only show properties of the relevant type in the filter dropdown
        $propertyTypeFilter = match($personType) {
            'tenant'   => 'block',
            'resident' => 'estate',
            default    => null,
        };

        // Count residents with no unit and no active/renewed lease (floating records)
        $unlinkedResidentsCount = Resident::query()
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->whereNull('property_unit_id')
            ->whereDoesntHave('leases', fn ($q) => $q->whereIn('status', ['active', 'renewed']))
            ->count();

        return view('residents.index', [
            'managementMode'          => $managementMode,
            'residents'               => $residents,
            'search'                  => $search,
            'selectedCategoryId'      => $selectedCategoryId,
            'selectedPropertyId'      => $selectedPropertyId,
            'selectedUnitId'          => $selectedUnitId,
            'personType'              => $personType,
            'pageLabel'               => $pageLabel,
            'unlinkedResidentsCount'  => $unlinkedResidentsCount,
            'navStats'                => $this->navigationStats(),
            'categories'         => ResidentCategory::query()
                ->when($business, fn ($query) => $query->where('business_id', $business->id))
                ->orderBy('name')
                ->get(),
            'properties'         => EstateProperty::query()
                ->when($business, fn ($query) => $query->where('business_id', $business->id))
                ->when($propertyTypeFilter, fn ($q) => $q->where('property_type', $propertyTypeFilter))
                ->orderBy('name')
                ->get(),
            'units'              => PropertyUnit::query()
                ->with('property')
                ->when($business, fn ($query) => $query->where('business_id', $business->id))
                ->orderBy('property_id')
                ->orderBy('unit_number')
                ->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $business   = BusinessContext::get() ?? auth()->user()?->business;
        $personType = $request->query('person_type'); // 'tenant' | 'resident' | null

        // Scope property type: tenants → block only, residents → estate only
        $propertyType = match($personType) {
            'tenant'   => 'block',
            'resident' => 'estate',
            default    => null,
        };

        $managementMode = $business?->management_mode ?? 'hybrid';
        $pageLabel = match(true) {
            $personType === 'tenant'     => 'Tenant',
            $personType === 'resident'   => 'Resident',
            $managementMode === 'rental' => 'Tenant',
            default                      => 'Resident',
        };

        $charges = ServiceCharge::query()
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        $categories = ResidentCategory::query()
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('residents.create', [
            'charges'        => $charges,
            'categories'     => $categories,
            'properties'     => $this->propertyOptions($business?->id, $propertyType),
            'availableUnits' => $this->availableUnitOptions($business?->id, null, $propertyType),
            'personType'     => $personType,
            'pageLabel'      => $pageLabel,
            'navStats'       => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;
        $businessId = $business?->id;
        abort_unless($businessId, 403, 'No workspace selected.');

        if ($business && ! $business->canAddResidentialUnits(1)) {
            $limit = $business->maxResidentialUnits();

            throw ValidationException::withMessages([
                'name' => sprintf('Plan limit reached (%s residential unit%s). Upgrade your plan to add more.', $limit ?? 0, ($limit ?? 0) === 1 ? '' : 's'),
            ]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'plot_number' => ['nullable', 'string', 'max:100'],
            'mobile_number' => ['nullable', 'string', 'max:40'],
            'alternative_phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'receipt_number' => ['nullable', 'string', 'max:50'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'resident_category_id' => [
                'nullable',
                Rule::exists('resident_categories', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'property_unit_id' => [
                'nullable',
                Rule::exists('property_units', 'id')->where(fn ($query) => $query
                    ->where('business_id', $businessId)
                    ->where('occupancy_status', PropertyUnit::STATUS_VACANT)),
            ],
            'status' => ['nullable', Rule::in(array_keys(\App\Models\Resident::STATUSES))],
        ]);

        $data['amount'] = $data['amount'] ?? null;
        $data['business_id'] = $businessId;

        $resident = DB::transaction(function () use ($data) {
            if (! empty($data['property_unit_id'])) {
                $unit = PropertyUnit::query()->lockForUpdate()->findOrFail($data['property_unit_id']);
                if ($unit->occupancy_status !== PropertyUnit::STATUS_VACANT) {
                    throw ValidationException::withMessages(['property_unit_id' => 'Select a vacant unit.']);
                }
                if (Resident::query()->where('property_unit_id', $unit->id)->exists()) {
                    throw ValidationException::withMessages(['property_unit_id' => 'This unit is already assigned to another resident.']);
                }

                $data['plot_number'] = $data['plot_number'] ?: $unit->unit_number;
                $data['amount'] = $data['amount'] ?? $unit->rent_amount;
                $unit->update(['occupancy_status' => PropertyUnit::STATUS_OCCUPIED]);
            }

            $data['amount'] = $data['amount'] ?? 0;

            return Resident::create($data);
        });

        $personType = $request->input('person_type');
        $redirectParams = $personType ? ['person_type' => $personType] : [];

        return redirect()
            ->route('residents.index', $redirectParams)
            ->with('status', 'New member registered.');
    }

    public function show(Resident $resident): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;
        $businessId = $business?->id;
        if ($businessId && (int) $resident->business_id !== (int) $businessId) {
            abort(403);
        }

        $resident->load(['payments.serviceCharge', 'category', 'unit.property', 'vehicles']);

        $charges = ServiceCharge::query()
            ->when($business, fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')
            ->get();
        $payments = $resident->payments()->orderByDesc('paid_on')->get();

        $totalsByCharge = $payments
            ->groupBy('service_charge_id')
            ->map(fn ($group) => $group->sum('amount'));

        return view('residents.show', [
            'resident' => $resident,
            'charges' => $charges,
            'payments' => $payments,
            'totalsByCharge' => $totalsByCharge,
            'categories' => ResidentCategory::query()
                ->when($business, fn ($query) => $query->where('business_id', $business->id))
                ->orderBy('name')
                ->get(),
            'properties' => $this->propertyOptions($business?->id, $resident->unit?->property?->property_type),
            'availableUnits' => $this->availableUnitOptions($business?->id, $resident->property_unit_id, $resident->unit?->property?->property_type),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request, Resident $resident): RedirectResponse
    {
        $businessId = BusinessContext::get()?->id ?? auth()->user()?->business_id;
        if ($businessId && $resident->business_id !== $businessId) {
            abort(403);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'plot_number' => ['nullable', 'string', 'max:100'],
            'mobile_number' => ['nullable', 'string', 'max:40'],
            'alternative_phone' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'receipt_number' => ['nullable', 'string', 'max:50'],
            'id_number' => ['nullable', 'string', 'max:50'],
            'resident_category_id' => [
                'nullable',
                Rule::exists('resident_categories', 'id')->where(fn ($query) => $query->where('business_id', $businessId)),
            ],
            'property_unit_id' => [
                'nullable',
                Rule::exists('property_units', 'id')->where(function ($query) use ($businessId, $resident) {
                    $query->where('business_id', $businessId)
                        ->where(function ($inner) use ($resident) {
                            $inner->where('occupancy_status', PropertyUnit::STATUS_VACANT);

                            if ($resident->property_unit_id) {
                                $inner->orWhere('id', $resident->property_unit_id);
                            }
                        });
                }),
            ],
            'status'      => ['nullable', Rule::in(array_keys(\App\Models\Resident::STATUSES))],
            'redirect_to' => ['nullable', 'string', 'max:2048'],
        ]);

        $redirectTo = $data['redirect_to'] ?? null;
        unset($data['redirect_to']);

        DB::transaction(function () use ($resident, $data): void {
            $oldUnitId = $resident->property_unit_id;
            $newUnitId = $data['property_unit_id'] ?? null;

            if ($oldUnitId && (int) $oldUnitId !== (int) $newUnitId) {
                PropertyUnit::query()
                    ->whereKey($oldUnitId)
                    ->lockForUpdate()
                    ->update(['occupancy_status' => PropertyUnit::STATUS_VACANT]);
            }

            if ($newUnitId) {
                $newUnit = PropertyUnit::query()->lockForUpdate()->findOrFail($newUnitId);
                if ((int) $newUnit->id !== (int) $oldUnitId && $newUnit->occupancy_status !== PropertyUnit::STATUS_VACANT) {
                    throw ValidationException::withMessages(['property_unit_id' => 'Select a vacant unit.']);
                }
                if ((int) $newUnit->id !== (int) $oldUnitId && Resident::query()->where('property_unit_id', $newUnit->id)->exists()) {
                    throw ValidationException::withMessages(['property_unit_id' => 'This unit is already assigned to another resident.']);
                }

                $data['plot_number'] = $data['plot_number'] ?: $newUnit->unit_number;
                $data['amount'] = $data['amount'] ?? $newUnit->rent_amount;
                $newUnit->update(['occupancy_status' => PropertyUnit::STATUS_OCCUPIED]);
            }

            $data['amount'] = $data['amount'] ?? 0;

            $resident->update($data);
        });

        if (is_string($redirectTo) && $redirectTo !== '') {
            $requestHost = $request->getHost();
            $redirectHost = parse_url($redirectTo, PHP_URL_HOST);

            if ($redirectHost === null && str_starts_with($redirectTo, '/')) {
                return redirect($redirectTo)->with('status', 'Resident updated.');
            }

            if ($redirectHost !== null && $requestHost !== '' && strcasecmp($redirectHost, $requestHost) === 0) {
                return redirect()->to($redirectTo)->with('status', 'Resident updated.');
            }
        }

        return redirect()
            ->route('residents.show', $resident)
            ->with('status', 'Resident updated.');
    }

    public function import(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'import_file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
            'clear_existing' => 'nullable|boolean',
        ]);

        $business = BusinessContext::get() ?? auth()->user()?->business;

        if ($request->boolean('clear_existing')) {
            $query = Resident::query();
            if ($business) {
                $query->where('business_id', $business->id);
            }
            $query->delete();
        }

        try {
            Excel::import(new ResidentsImport($business?->id), $data['import_file']);
        } catch (\Throwable $exception) {
            return back()
                ->withErrors(['import_file' => 'Import failed: ' . $exception->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('residents.index')
            ->with('status', 'Residents imported successfully.');
    }

    private function propertyOptions(?int $businessId, ?string $propertyType = null)
    {
        return EstateProperty::query()
            ->when($businessId, fn ($query) => $query->where('business_id', $businessId))
            ->when($propertyType, fn ($query) => $query->where('property_type', $propertyType))
            ->orderBy('name')
            ->get();
    }

    private function availableUnitOptions(?int $businessId, ?int $currentUnitId = null, ?string $propertyType = null)
    {
        return PropertyUnit::query()
            ->with('property')
            ->when($businessId, fn ($query) => $query->where('business_id', $businessId))
            ->when($propertyType, fn ($query) => $query->whereHas('property', fn ($q) => $q->where('property_type', $propertyType)))
            ->where(function ($query) use ($currentUnitId) {
                $query->where(function ($inner) {
                    $inner->where('occupancy_status', PropertyUnit::STATUS_VACANT)
                        ->whereDoesntHave('resident');
                });

                if ($currentUnitId) {
                    $query->orWhere('id', $currentUnitId);
                }
            })
            ->orderBy('property_id')
            ->orderBy('unit_number')
            ->get();
    }
}
