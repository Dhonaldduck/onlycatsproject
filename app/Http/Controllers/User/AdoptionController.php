<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cat;
use App\Models\AdoptionRequest;
use Illuminate\Support\Facades\Auth;

class AdoptionController extends Controller
{
    /**
     * Daftar kucing siap adopsi
     */
    public function index()
    {
        $cats = Cat::where('status', 'ready')
            ->with('medicalRecords')
            ->latest()
            ->get();

        return view('user.adoption.index', compact('cats'));
    }

    /**
     * Ajukan adopsi
     */
    public function store(Request $request, $cat_id)
    {
        $cat = Cat::where('status', 'ready')->findOrFail($cat_id);

        // Cegah double request oleh user yang sama
        $exists = AdoptionRequest::where('cat_id', $cat_id)
            ->where('adopter_id', Auth::id())
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->with('error', 'Kamu sudah mengajukan adopsi untuk kucing ini.');
        }

        AdoptionRequest::create([
            'cat_id' => $cat->id,
            'adopter_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return redirect()
    ->route('user.adoption.my')
    ->with('success', 'Permohonan adopsi berhasil dikirim.');

    }

    /**
     * Daftar pengajuan adopsi milik user
     */
    public function myAdoptions()
    {
        $adoptions = AdoptionRequest::where('adopter_id', Auth::id())
            ->with('cat')
            ->latest()
            ->get();

        return view('user.adoption.my', compact('adoptions'));
    }
}
