<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        return view('landing', [
            'plans' => $this->activePlans(),
        ]);
    }

    public function pricing(): View
    {
        return view('pricing', [
            'plans' => $this->activePlans(),
        ]);
    }

    private function activePlans()
    {
        if (! Schema::hasTable('plans')) {
            return collect();
        }

        return Plan::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('price_kes')
            ->get();
    }
}
