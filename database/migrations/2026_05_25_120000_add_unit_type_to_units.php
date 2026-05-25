<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('charge_runs', 'heating_period_id')) {
            Schema::table('charge_runs', function (Blueprint $table) {
                $table->foreignId('heating_period_id')->nullable()->after('notes')->constrained()->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('charge_runs', 'heating_period_id')) {
            Schema::table('charge_runs', function (Blueprint $table) {
                $table->dropConstrainedForeignId('heating_period_id');
            });
        }
    }
};
