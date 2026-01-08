<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RescueReport;
use App\Models\AdoptionRequest;

class SystemReportController extends Controller
{
    public function index()
    {
        // Rescue approved (ambil cat + status sekarang)
        $rescueApproved = RescueReport::with('cat')
            ->where('status', 'approved')
            ->latest()
            ->get();

        // Adoption approved (ambil cat + status sekarang)
        $adoptionApproved = AdoptionRequest::with('cat')
            ->where('status', 'approved')
            ->latest()
            ->get();

        $rescueApprovedCount = $rescueApproved->count();
        $adoptionApprovedCount = $adoptionApproved->count();
        $totalMovement = $rescueApprovedCount + $adoptionApprovedCount;

        // share % (hindari divide by zero)
        $rescueShare = $totalMovement > 0 ? round(($rescueApprovedCount / $totalMovement) * 100) : 0;
        $adoptionShare = $totalMovement > 0 ? round(($adoptionApprovedCount / $totalMovement) * 100) : 0;

        return view('admin.reports.index', compact(
            'rescueApproved',
            'adoptionApproved',
            'rescueApprovedCount',
            'adoptionApprovedCount',
            'totalMovement',
            'rescueShare',
            'adoptionShare'
        ));
    }
}
