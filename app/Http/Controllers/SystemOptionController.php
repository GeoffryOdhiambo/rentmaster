<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Support\SystemSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SystemOptionController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin($request);

        return view('system.options', [
            'settings' => SystemSettings::get(),
            'navStats' => $this->navigationStats(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $this->ensureAdmin($request);

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:png,ico', 'max:1024'],
        ]);

        $settings = SystemSetting::current();
        $settings->site_name = $validated['site_name'];

        if ($request->hasFile('logo')) {
            $this->deleteExisting($settings->logo_path);
            $settings->logo_path = $request->file('logo')->store('branding', 'public');
        }

        if ($request->hasFile('favicon')) {
            $this->deleteExisting($settings->favicon_path);
            $settings->favicon_path = $request->file('favicon')->store('branding', 'public');
        }

        $settings->save();
        SystemSettings::refresh();

        return redirect()
            ->route('system.options.index')
            ->with('status', 'System branding updated successfully.');
    }

    private function deleteExisting(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private function ensureAdmin(Request $request): void
    {
        $user = $request->user();
        abort_unless($user?->role === 'admin' && empty($user->business_id), 403);
    }
}
