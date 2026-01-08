<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'cat_id',
        'clinic_user_id',
        'diagnosis',
        'treatment',
        'notes',
        'health_status',
    ];

    /* ================= RELATIONS ================= */

    public function cat()
    {
        return $this->belongsTo(Cat::class);
    }

    public function clinicUser()
{
    return $this->belongsTo(\App\Models\User::class, 'clinic_user_id');
}

}
