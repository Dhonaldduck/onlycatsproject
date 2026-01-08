<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProfileController;

// USER
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\RescueController as UserRescueController;
use App\Http\Controllers\User\AdoptionController as UserAdoptionController;

// ADMIN
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RescueApprovalController;
use App\Http\Controllers\Admin\AdoptionApprovalController;
use App\Http\Controllers\Admin\SystemReportController; // ✅ NEW

// CLINIC
use App\Http\Controllers\Clinic\MedicalRecordController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::view('/', 'home')->name('home');

/*
|--------------------------------------------------------------------------
| Redirect /dashboard berdasarkan role (setelah login)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();

    if (!$user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin'  => redirect()->route('admin.dashboard'),
        'clinic' => redirect()->route('clinic.dashboard'),
        default  => redirect()->route('user.dashboard'),
    };
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile (Breeze)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| USER Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/dashboard/full', [UserDashboardController::class, 'full'])
            ->name('dashboard.full');

        // Rescue
        Route::get('/rescue', [UserRescueController::class, 'index'])
            ->name('rescue.index');

        Route::get('/rescue/create', [UserRescueController::class, 'create'])
            ->name('rescue.create');

        Route::post('/rescue', [UserRescueController::class, 'store'])
            ->name('rescue.store');

        Route::get('/rescue/{rescue}', [UserRescueController::class, 'show'])
            ->name('rescue.show');

        // Adoption
        Route::get('/adoption', [UserAdoptionController::class, 'index'])
            ->name('adoption.index');

        Route::post('/adoption/{cat}', [UserAdoptionController::class, 'store'])
            ->name('adoption.store');

        Route::get('/my-adoption', [UserAdoptionController::class, 'myAdoptions'])
            ->name('adoption.my');
    });

/*
|--------------------------------------------------------------------------
| ADMIN Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // ✅ System Reports (NEW)
        // URL: /admin/reports
        // Name: admin.reports.index
        Route::get('/reports', [SystemReportController::class, 'index'])
            ->name('reports.index');

        // Rescue review page
        Route::get('/rescues', [RescueApprovalController::class, 'index'])
            ->name('rescues.index');

        Route::get('/rescues/{rescueReport}', [RescueApprovalController::class, 'show'])->name('rescues.show');
        
        // Approve / Reject rescue
        Route::patch('/rescues/{rescueReport}/approve', [RescueApprovalController::class, 'approve'])
            ->name('rescues.approve');

        Route::patch('/rescues/{rescueReport}/reject', [RescueApprovalController::class, 'reject'])
            ->name('rescues.reject');

        // Adoption requests
        Route::get('/adoptions', [AdoptionApprovalController::class, 'index'])
            ->name('adoptions.index');

        // Cats ready for adoption list
        Route::get('/cats/ready', [AdminDashboardController::class, 'readyCats'])
            ->name('cats.ready');
    });

/*
|--------------------------------------------------------------------------
| CLINIC Routes
|--------------------------------------------------------------------------
*/
Route::prefix('clinic')
    ->name('clinic.')
    ->middleware(['web', 'auth', 'role:clinic'])
    ->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Clinic\DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/medical', [MedicalRecordController::class, 'index'])
            ->name('medical.index');

        Route::get('/medical/{cat}', [MedicalRecordController::class, 'show'])
            ->name('medical.show');

        Route::get('/medical/{cat}/create', [MedicalRecordController::class, 'create'])
            ->name('medical.create');

        Route::post('/medical/{cat}', [MedicalRecordController::class, 'store'])
            ->name('medical.store');
    });

require __DIR__ . '/auth.php';
