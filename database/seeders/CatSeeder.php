<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Cat;
use App\Models\RescueReport;
use App\Models\MedicalRecord;

class CatSeeder extends Seeder
{
    public function run(): void
    {
        $volunteer = User::where('role', 'user')->first();
        $clinic = User::where('role', 'clinic')->first();

        // Cat
        $cat = Cat::create([
            'name' => 'Oyen',
            'gender' => 'male',
            'age' => 2,
            'description' => 'Kucing rescue jalanan',
            'status' => 'rescued',
            'rescued_by' => $volunteer->id,
        ]);

        // Rescue Report
        RescueReport::create([
            'cat_id' => $cat->id,
            'volunteer_id' => $volunteer->id,
            'location' => 'Depan kampus',
            'condition' => 'Luka ringan',
            'report_date' => now(),
        ]);

        // Medical Record
        MedicalRecord::create([
            'cat_id' => $cat->id,
            'clinic_user_id' => $clinic->id,
            'diagnosis' => 'Infeksi ringan',
            'treatment' => 'Antibiotik',
            'notes' => 'Kondisi membaik',
            'health_status' => 'healthy',
        ]);
    }
}
