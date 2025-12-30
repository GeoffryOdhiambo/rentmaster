<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $plans = collect();

        if (Schema::hasTable('plans')) {
            $plans = Plan::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('price_kes')
                ->get();
        }

        return view('landing', [
            'plans' => $plans,
        ]);
    }
}

