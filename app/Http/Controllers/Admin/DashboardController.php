<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use App\Models\AdoptionRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCats = Cat::count();
        $rescuedCats = Cat::where('status', 'rescued')->count();
        $readyForAdoption = Cat::where('status', 'ready')->count();

        $approvedAdoptions = AdoptionRequest::where('status', 'approved')->count();
        $pendingAdoptions  = AdoptionRequest::where('status', 'pending')->count();

        // ✅ karena file view ada di: resources/views/admin/dashboard/dashboard.blade.php
        return view('admin.dashboard.dashboard', compact(
            'totalCats',
            'rescuedCats',
            'readyForAdoption',
            'approvedAdoptions',
            'pendingAdoptions'
        ));
    }
    public function readyCats()
{
    $cats = Cat::where('status', 'ready')
        ->latest()
        ->get();

    return view('admin.cats.ready', compact('cats'));
}
}
