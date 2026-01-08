<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /* ================= RELATIONS ================= */

    // Volunteer → rescue reports
    public function rescueReports()
    {
        return $this->hasMany(RescueReport::class, 'volunteer_id');
    }

    // Clinic user → medical records
    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'clinic_user_id');
    }

    // Adopter → adoption requests
    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class, 'adopter_id');
    }

    // Volunteer → cats rescued
    public function rescuedCats()
    {
        return $this->hasMany(Cat::class, 'rescued_by');
    }

    /* ================= ROLE HELPERS ================= */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isClinic()
    {
        return $this->role === 'clinic';
    }

    public function isUser()
    {
        return $this->role === 'user';
    }
}
