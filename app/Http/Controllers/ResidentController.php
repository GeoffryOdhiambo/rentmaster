<?php

namespace App\Http\Controllers;

use App\Imports\ResidentsImport;
use App\Models\Resident;
use App\Models\ResidentCategory;
use App\Models\ServiceCharge;
use App\Support\BusinessContext;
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
        ]);

        $selectedCategoryId = $data['resident_category_id'] ?? null;

        $residentQuery = Resident::query()->with('category');
        if ($business) {
            $residentQuery->where('business_id', $business->id);
        }

        $residents = $residentQuery
            ->when($selectedCategoryId === 'uncategorized', fn ($query) => $query->whereNull('resident_category_id'))
            ->when($selectedCategoryId && $selectedCategoryId !== 'uncategorized', fn ($query) => $query->where('resident_category_id', $selectedCategoryId))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                        $inner
                            ->where('name', 'like', '%' . $search . '%')
                            ->orWhere('mobile_number', 'like', '%' . $search . '%')
                            ->orWhere('alternative_phone', 'like', '%' . $search . '%')
                            ->orWhere('plot_number', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%')
                            ->orWhere('id_number', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->get();

        return view('residents.index', [
            'residents' => $residents,
            'search' => $search,
            'selectedCategoryId' => $selectedCategoryId,
            'navStats' => $this->navigationStats(),
            'categories' => ResidentCategory::query()
                ->when($business, fn ($query) => $query->where('business_id', $business->id))
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function create(): View
    {
        $charges = ServiceCharge::query()
            ->when(($business = BusinessContext::get() ?? auth()->user()?->business), fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        $categories = ResidentCategory::query()
            ->when(($business = BusinessContext::get() ?? auth()->user()?->business), fn ($q) => $q->where('business_id', $business->id))
            ->orderBy('name')
            ->get();

        return view('residents.create', [
            'charges' => $charges,
            'categories' => $categories,
            'navStats' => $this->navigationStats(),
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
        ]);

        $data['amount'] = $data['amount'] ?? 0;
        $data['business_id'] = $businessId;

        $resident = Resident::create($data);

        return redirect()
            ->route('residents.show', $resident)
            ->with('status', 'New member registered.');
    }

    public function show(Resident $resident): View
    {
        $business = BusinessContext::get() ?? auth()->user()?->business;
        $businessId = $business?->id;
        if ($businessId && (int) $resident->business_id !== (int) $businessId) {
            abort(403);
        }

        $resident->load(['payments.serviceCharge', 'category']);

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
            'redirect_to' => ['nullable', 'string', 'max:2048'],
        ]);

        $redirectTo = $data['redirect_to'] ?? null;
        unset($data['redirect_to']);

        $resident->update($data);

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
}
