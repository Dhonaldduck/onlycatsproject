<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RescueReport;
use Illuminate\Http\Request;

class RescueApprovalController extends Controller
{
    public function index()
    {
        $reports = RescueReport::with(['cat', 'volunteer'])
            ->latest()
            ->get();

        return view('admin.dashboard.rescuerequest', compact('reports'));
    }

    public function show(RescueReport $rescueReport)
    {
        $rescueReport->load(['cat','volunteer']);
        return view('admin.dashboard.rescue_show', ['report' => $rescueReport]);
    }

    public function approve(RescueReport $rescueReport)
    {
        // 1) Lock: jangan bisa approve kalau sudah diproses
        if ($rescueReport->status !== 'pending') {
            return back()->with('error', 'Rescue report already processed.');
        }

        // 2) Safety: kalau cat belum ada (harusnya ada, tapi jaga-jaga)
        if (!$rescueReport->cat) {
            return back()->with('error', 'Cat data not found for this rescue report.');
        }

        // 3) Update rescue report status + metadata approval
        $rescueReport->update([
            'status'      => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejected_at' => null, // bersihkan kalau sebelumnya pernah reject (jaga-jaga)
        ]);

        // 4) Update status cat -> rescued
        $rescueReport->cat->update([
            'status' => 'rescued',
        ]);

        return back()->with('success', 'Rescue report approved.');
    }

    public function reject(RescueReport $rescueReport)
    {
        // 1) Lock: jangan bisa reject kalau sudah diproses
        if ($rescueReport->status !== 'pending') {
            return back()->with('error', 'Rescue report already processed.');
        }

        // 2) Update rescue report status + metadata reject
        $rescueReport->update([
            'status'      => 'rejected',
            'rejected_at' => now(),
            'admin_note' => $request->input('admin_note'),
            // bersihkan metadata approve supaya konsisten
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return back()->with('success', 'Rescue report rejected.');
    }
}
