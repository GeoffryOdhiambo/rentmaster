<?php

namespace App\Http\Controllers;

use App\Imports\ReconciliationsImport;
use App\Models\Reconciliation;
use App\Support\BusinessContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ReconciliationController extends Controller
{
    public function index(Request $request): View
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $pending = Reconciliation::query()
            ->where('business_id', $business->id)
            ->where('status', Reconciliation::STATUS_PENDING)
            ->latest()
            ->limit(200)
            ->get();

        $matched = Reconciliation::query()
            ->where('business_id', $business->id)
            ->where('status', Reconciliation::STATUS_MATCHED)
            ->latest('processed_at')
            ->limit(50)
            ->get();

        return view('reconciliation.index', [
            'pending' => $pending,
            'matched' => $matched,
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function import(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $data = $request->validate([
            'import_file' => 'required|file|mimes:xls,xlsx,csv|max:10240',
            'source' => 'nullable|string|max:50',
        ]);

        $source = $data['source'] ?? 'import';
        $import = new ReconciliationsImport($business->id, $source);

        try {
            DB::transaction(function () use ($import, $data): void {
                Excel::import($import, $data['import_file']);
            });
        } catch (\Throwable $exception) {
            return back()
                ->withErrors(['import_file' => 'Import failed: ' . $exception->getMessage()])
                ->withInput();
        }

        return redirect()
            ->route('reconciliation.index')
            ->with('status', sprintf('Reconciliation rows imported (%d row%s).', $import->importedCount(), $import->importedCount() === 1 ? '' : 's'));
    }

    public function autoMatch(Request $request): RedirectResponse
    {
        $business = BusinessContext::get() ?? $request->user()?->business;
        abort_unless($business, 403, 'No workspace selected.');

        $validated = $request->validate([
            'limit' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ]);

        $limit = (int) ($validated['limit'] ?? 200);

        Artisan::call('reconciliation:auto-match', [
            '--business_id' => $business->id,
            '--limit' => $limit,
        ]);

        return redirect()
            ->route('reconciliation.index')
            ->with('status', 'Auto-match completed.');
    }
}
