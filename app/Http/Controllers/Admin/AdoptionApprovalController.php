<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdoptionRequest;
use App\Models\Cat;
use Illuminate\Support\Facades\DB;

class AdoptionApprovalController extends Controller
{
    /**
     * Daftar semua pengajuan adopsi
     */
    public function index(Request $request)
{
    $query = AdoptionRequest::with(['cat', 'adopter'])->latest();

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $adoptions = $query->get();

    return view('admin.adoption.index', compact('adoptions'));
}

    /**
     * Detail pengajuan adopsi
     */
    public function show($id)
    {
        $adoption = AdoptionRequest::with([
                'cat',
                'cat.medicalRecords.clinicUser',
                'adopter'
            ])->findOrFail($id);

        return view('admin.adoption.show', compact('adoption'));
    }

    /**
     * Approve adopsi
     */
    public function approve(Request $request, $id)
    {
        DB::transaction(function () use ($id) {

            $adoption = AdoptionRequest::findOrFail($id);
            $cat = Cat::findOrFail($adoption->cat_id);

            // update adoption
            $adoption->update([
                'status' => 'approved',
            ]);

            // update cat
            $cat->update([
                'status' => 'adopted',
            ]);

            // tolak semua request lain untuk kucing ini
            AdoptionRequest::where('cat_id', $cat->id)
                ->where('id', '!=', $adoption->id)
                ->update([
                    'status' => 'rejected',
                    'admin_note' => 'Kucing sudah diadopsi oleh adopter lain.'
                ]);
        });

        return redirect()
            ->route('admin.adoption.index')
            ->with('success', 'Adopsi berhasil disetujui.');
    }

    /**
     * Reject adopsi
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_note' => 'required|string'
        ]);

        AdoptionRequest::findOrFail($id)->update([
            'status' => 'rejected',
            'admin_note' => $request->admin_note,
        ]);

        return redirect()
            ->route('admin.adoption.index')
            ->with('success', 'Adopsi berhasil ditolak.');
    }
}
