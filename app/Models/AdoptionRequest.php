<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdoptionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'cat_id',
        'adopter_id',
        'status',
        'admin_note',
    ];

    /* ================= RELATIONS ================= */

    public function cat()
    {
        return $this->belongsTo(Cat::class);
    }

    public function adopter()
    {
        return $this->belongsTo(User::class, 'adopter_id');
    }
}
