<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cat_id')
                  ->constrained('cats')
                  ->cascadeOnDelete();

            $table->foreignId('clinic_user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->text('diagnosis');
            $table->text('treatment')->nullable();
            $table->text('notes')->nullable();

            $table->enum('health_status', ['under_treatment', 'recovering', 'ready_for_adoption'])
->default('under_treatment');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_records');
    }
};
