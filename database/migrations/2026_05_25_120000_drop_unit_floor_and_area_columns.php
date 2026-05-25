<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('expense_bills')) {
            DB::table('expense_bills')->where('distribution_method', 'net_m2')->update(['distribution_method' => 'share_ratio']);
        }

        if (Schema::hasTable('heating_periods')) {
            DB::table('heating_periods')->where('distribution_method', 'net_m2')->update(['distribution_method' => 'share_ratio']);
        }

        $columns = array_filter(
            ['floor', 'gross_m2', 'net_m2'],
            fn (string $column) => Schema::hasColumn('units', $column),
        );

        if ($columns !== []) {
            Schema::table('units', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->unsignedTinyInteger('floor')->nullable();
            $table->decimal('gross_m2', 8, 2)->nullable();
            $table->decimal('net_m2', 8, 2)->nullable();
        });
    }
};
