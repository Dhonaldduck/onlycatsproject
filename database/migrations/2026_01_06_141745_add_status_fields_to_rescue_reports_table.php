<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('rescue_reports', function (Blueprint $table) {
            // kalau belum ada status
            if (!Schema::hasColumn('rescue_reports', 'status')) {
                $table->string('status')->default('pending')->after('report_date');
            }

            if (!Schema::hasColumn('rescue_reports', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('status');
            }

            if (!Schema::hasColumn('rescue_reports', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }

            if (!Schema::hasColumn('rescue_reports', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('approved_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('rescue_reports', function (Blueprint $table) {
            $table->dropColumn(['status', 'approved_by', 'approved_at', 'rejected_at']);
        });
    }
};
