<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cat extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'breed',
        'photo_path',
        'gender',
        'age',
        'description',
        'status',
        'rescued_by',
    ];

    /* ================= RELATIONS ================= */

    public function rescuer()
    {
        return $this->belongsTo(User::class, 'rescued_by');
    }

    public function rescueReport()
{
    return $this->hasOne(\App\Models\RescueReport::class);
}


    public function medicalRecords()
{
    return $this->hasMany(\App\Models\MedicalRecord::class);
}


    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    /* ================= HELPERS ================= */

    public function isReadyForAdoption()
    {
        return $this->status === 'ready';
    }
}
