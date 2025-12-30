<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

class FeaturesController extends Controller
{
    public function estateManagementSystem(): RedirectResponse
    {
        return redirect()->route('core.estate-management-system');
    }
}
