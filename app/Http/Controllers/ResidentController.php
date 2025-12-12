<?php

namespace App\Http\Controllers;

use App\Imports\ResidentsImport;
use App\Models\Resident;
use App\Models\ServiceCharge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ResidentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $residents = Resident::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner
                        ->where('name', 'like', '%' . $search . '%')
                        ->orWhere('mobile_number', 'like', '%' . $search . '%')
                        ->orWhere('plot_number', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->get();

        return view('residents.index', [
            'residents' => $residents,
            'search' => $search,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function create(): View
    {
        $charges = ServiceCharge::orderBy('name')->get();

        return view('residents.create', [
            'charges' => $charges,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'plot_number' => ['nullable', 'string', 'max:100'],
            'mobile_number' => ['nullable', 'string', 'max:40'],
            'email' => ['nullable', 'email', 'max:255'],
            'receipt_number' => ['nullable', 'string', 'max:50'],
        ]);

        $data['amount'] = $data['amount'] ?? 0;

        $resident = Resident::create($data);

        return redirect()
            ->route('residents.show', $resident)
            ->with('status', 'New member registered.');
    }

    public function show(Resident $resident): View
    {
        $resident->load(['payments.serviceCharge']);

        $charges = ServiceCharge::orderBy('name')->get();
        $payments = $resident->payments()->orderByDesc('paid_on')->get();

        $totalsByCharge = $payments
            ->groupBy('service_charge_id')
            ->map(fn ($group) => $group->sum('amount'));

        return view('residents.show', [
            'resident' => $resident,
            'charges' => $charges,
            'payments' => $payments,
            'totalsByCharge' => $totalsByCharge,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'import_file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
            'clear_existing' => 'nullable|boolean',
        ]);

        if ($request->boolean('clear_existing')) {
            Resident::query()->delete();
        }

        try {
            Excel::import(new ResidentsImport, $data['import_file']);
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
