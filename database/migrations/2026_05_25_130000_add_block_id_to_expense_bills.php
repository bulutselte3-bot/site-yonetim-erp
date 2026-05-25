<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('expense_bills', 'block_id')) {
            Schema::table('expense_bills', function (Blueprint $table) {
                $table->foreignId('block_id')->nullable()->after('expense_category_id')->constrained()->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('expense_bills', 'block_id')) {
            Schema::table('expense_bills', function (Blueprint $table) {
                $table->dropConstrainedForeignId('block_id');
            });
        }
    }
};
