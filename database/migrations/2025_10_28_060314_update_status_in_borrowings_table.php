<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('borrowings', 'status')) {
            // Cek apakah enum sudah mengandung 'pending'
            $column = DB::selectOne("SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'borrowings' AND COLUMN_NAME = 'status'");
            $type = $column?->COLUMN_TYPE ?? '';
            if (strpos($type, "'pending'") === false || strpos($type, "'approved'") === false || strpos($type, "'rejected'") === false) {
                Schema::table('borrowings', function (Blueprint $table) {
                    $table->enum('status', ['pending', 'approved', 'rejected', 'borrowed', 'returned', 'overdue'])
                          ->default('pending')
                          ->change();
                });
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('borrowings', 'status')) {
            Schema::table('borrowings', function (Blueprint $table) {
                $table->enum('status', ['borrowed', 'returned', 'overdue'])
                      ->default('borrowed')
                      ->change();
            });
        }
    }
};
