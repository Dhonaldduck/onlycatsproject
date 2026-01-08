<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RescueReport extends Model
{
    use HasFactory;

    protected $fillable = [
    'cat_id',
    'volunteer_id',
    'location',
    'condition',   // ✅ WAJIB TAMBAH INI
    'report_date',
    'notes',
    'status',
    'approved_by',
    'approved_at',
    'rejected_at',
];

    // relasi (kalau sudah ada, biarkan)
    public function cat() { 
        return $this->belongsTo(\App\Models\Cat::class);
    }
    public function volunteer() { 
        return $this->belongsTo(\App\Models\User::class, 'volunteer_id'); 
    }

}
