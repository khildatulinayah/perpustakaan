<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (!Schema::hasColumn('borrowings', 'fine_amount')) {
                $table->decimal('fine_amount', 10, 2)->default(0)->after('notes');
            }
            if (!Schema::hasColumn('borrowings', 'fine_paid')) {
                $table->boolean('fine_paid')->default(false)->after('fine_amount');
            }
            if (!Schema::hasColumn('borrowings', 'fine_calculated_at')) {
                $table->timestamp('fine_calculated_at')->nullable()->after('fine_paid');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('borrowings', 'fine_amount')) $drops[] = 'fine_amount';
            if (Schema::hasColumn('borrowings', 'fine_paid')) $drops[] = 'fine_paid';
            if (Schema::hasColumn('borrowings', 'fine_calculated_at')) $drops[] = 'fine_calculated_at';
            if (!empty($drops)) $table->dropColumn($drops);
        });
    }
};
