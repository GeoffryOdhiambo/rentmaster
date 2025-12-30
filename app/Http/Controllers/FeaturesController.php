<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class FeaturesController extends Controller
{
    public function estateManagementSystem(): View
    {
        return view('marketing.features.estate-management-system');
    }
}

