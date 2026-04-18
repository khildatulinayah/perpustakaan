<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (!Schema::hasColumn('borrowings', 'fine_paid_amount')) {
                $table->decimal('fine_paid_amount', 10, 2)->default(0)->after('fine_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            if (Schema::hasColumn('borrowings', 'fine_paid_amount')) {
                $table->dropColumn('fine_paid_amount');
            }
        });
    }
};
