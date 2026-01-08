<?php

namespace App\Http\Controllers\Clinic;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cat;
use App\Models\MedicalRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MedicalRecordController extends Controller
{
    /**
     * Daftar kucing yang bisa ditangani clinic
     */
    public function index()
    {
        $cats = \App\Models\Cat::with('rescueReport')
            ->whereHas('rescueReport', function ($q) {
                $q->where('status', 'approved');
            })
            ->where('status', '!=', 'adopted')
            ->latest()
            ->get();

        return view('clinic.medical.index', compact('cats'));
    }

    /**
     * Form input rekam medis
     */
    public function create($cat_id)
    {
        $cat = \App\Models\Cat::with('rescueReport')->findOrFail($cat_id);

        if ($cat->status === 'adopted') {
            return redirect()->route('clinic.dashboard')->with('error', 'Cat sudah diadopsi.');
        }

        if (!$cat->rescueReport || $cat->rescueReport->status !== 'approved') {
            return redirect()->route('clinic.dashboard')->with('error', 'Cat belum disetujui admin untuk diperiksa.');
        }

        return view('clinic.medical.create', compact('cat'));
    }

    /**
     * Simpan rekam medis & update status kucing
     */
    public function store(Request $request, Cat $cat_id)
    {
        $request->validate([
            'diagnosis' => 'required|string|max:255',
            'treatment' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'health_status' => 'required|in:under_treatment,recovering,ready_for_adoption',
        ]);


        DB::transaction(function () use ($request, $cat_id) {

            $cat = Cat::findOrFail($cat_id);

            // Simpan medical record
            MedicalRecord::create([
                'cat_id' => $cat->id,
                'clinic_user_id' => Auth::id(),
                'diagnosis' => $request->diagnosis,
                'treatment' => $request->treatment,
                'notes' => $request->notes,
                'health_status' => $request->health_status,
            ]);

            // Update status cat
            if ($request->health_status === 'ready_for_adoption') {
                $cat->update(['status' => 'ready']);
            } else {
                $cat->update(['status' => 'treated']);
            }
        });

        return redirect()->route('clinic.medical.show', $cat->id)
            ->with('success', 'Medical record berhasil ditambahkan.');
    }

    /**
     * Riwayat medis kucing
     */

    public function show(Cat $cat)
    {
        $cat->load([
            'medicalRecords' => fn($q) => $q->with('clinicUser')->latest(),
        ]);

        return view('clinic.medical.show', compact('cat'));
    }

}
