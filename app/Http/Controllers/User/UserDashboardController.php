<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Rescue;
use App\Models\AdoptionRequest;

class UserDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Rescue berdasarkan volunteer
        $rescuedCats = Rescue::where('volunteer_id', $user->id)->count();

        // Adoption Request berdasarkan user
        $totalAdoptions = AdoptionRequest::where('adopter_id', $user->id)->count();

        $pendingAdoptions = AdoptionRequest::where('adopter_id', $user->id)
                                           ->where('status', 'pending')
                                           ->count();

        $approvedAdoptions = AdoptionRequest::where('adopter_id', $user->id)
                                            ->where('status', 'approved')
                                            ->count();

        return view('user.dashboard.index', [
            'rescuedCats'       => $rescuedCats,
            'totalAdoptions'    => $totalAdoptions,
            'pendingAdoptions'  => $pendingAdoptions,
            'approvedAdoptions' => $approvedAdoptions,
        ]);
    }

    public function full()
    {
        $user = Auth::user();

        $rescuedCats = Rescue::where('volunteer_id', $user->id)->count();

        $totalAdoptions = AdoptionRequest::where('adopter_id', $user->id)->count();

        $pendingAdoptions = AdoptionRequest::where('adopter_id', $user->id)
                                           ->where('status', 'pending')
                                           ->count();

        $approvedAdoptions = AdoptionRequest::where('adopter_id', $user->id)
                                            ->where('status', 'approved')
                                            ->count();

        return view('user.dashboard.full', [
            'rescuedCats'       => $rescuedCats,
            'totalAdoptions'    => $totalAdoptions,
            'pendingAdoptions'  => $pendingAdoptions,
            'approvedAdoptions' => $approvedAdoptions,
        ]);
    }
}
