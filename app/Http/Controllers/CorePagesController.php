<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CorePagesController extends Controller
{
    public function serviceChargeManagement(): View
    {
        return view('marketing.core.service-charge-management');
    }

    public function estateManagementSystem(): View
    {
        return view('marketing.core.estate-management-system');
    }

    public function mpesaServiceChargeCollection(): View
    {
        return view('marketing.core.mpesa-service-charge-collection');
    }
}

