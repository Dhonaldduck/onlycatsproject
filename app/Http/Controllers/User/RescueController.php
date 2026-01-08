<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cat;
use App\Models\RescueReport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RescueController extends Controller
{
    /**
     * Menampilkan daftar rescue milik volunteer
     */
    public function index()
    {
        $rescues = RescueReport::where('volunteer_id', Auth::id())
                    ->with('cat')
                    ->latest()
                    ->get();

        return view('user.rescue.index', compact('rescues'));
    }

    /**
     * Form laporan rescue
     */
    public function create()
    {
        return view('user.rescue.create');
    }

    /**
     * Simpan laporan rescue + data kucing
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:100',
            'breed' => 'nullable|string|max:100',
            'gender' => 'required|in:male,female',
            'age' => 'nullable|integer|min:0',
            'description' => 'nullable|string',

            // foto opsional
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',

            'location' => 'required|string|max:255',
            'condition' => 'required|string',
            'report_date' => 'required|date',
        ]);

    DB::transaction(function () use ($request) {

        // 1) upload foto (opsional)
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('cats', 'public');
        }

        // 2) simpan cat
        $cat = \App\Models\Cat::create([
            'name' => $request->name,
            'breed' => $request->breed,
            'photo_path' => $photoPath,
            'gender' => $request->gender,
            'age' => $request->age,
            'description' => $request->description,
            'status' => 'rescued',
            'rescued_by' => Auth::id(),
        ]);

        // 3) simpan rescue report (pending)
        \App\Models\RescueReport::create([
            'cat_id' => $cat->id,
            'volunteer_id' => Auth::id(),
            'location' => $request->location,
            'condition' => $request->condition,
            'report_date' => $request->report_date,
            'status' => 'pending',
        ]);
    });

     return redirect()->route('user.rescue.index')->with('success', 'Laporan rescue berhasil dikirim');
     
    }

    /**
     * Detail rescue
     */
    public function show($id)
{
    $rescue = RescueReport::with('cat', 'cat.medicalRecords')
        ->where('volunteer_id', Auth::id())
        ->findOrFail($id);

    return view('user.rescue.show', compact('rescue'));
}

}
