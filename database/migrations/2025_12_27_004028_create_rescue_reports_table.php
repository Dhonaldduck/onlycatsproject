<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rescue_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('cat_id')
                  ->constrained('cats')
                  ->cascadeOnDelete();

            $table->foreignId('volunteer_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('location');
            $table->text('condition');
            $table->date('report_date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rescue_reports');
    }
};
