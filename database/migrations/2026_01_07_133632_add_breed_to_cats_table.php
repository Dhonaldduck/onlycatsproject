<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cats', function (Blueprint $table) {
            if (!Schema::hasColumn('cats', 'breed')) {
                $table->string('breed')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cats', function (Blueprint $table) {
            if (Schema::hasColumn('cats', 'breed')) {
                $table->dropColumn('breed');
            }
        });
    }
};
