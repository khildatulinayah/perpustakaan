<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('borrowings') && Schema::hasColumn('borrowings', 'borrow_date')) {
            // Jadikan borrow_date nullable agar request pending bisa disimpan tanpa tanggal pinjam
            DB::statement("ALTER TABLE `borrowings` MODIFY `borrow_date` DATE NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('borrowings') && Schema::hasColumn('borrowings', 'borrow_date')) {
            // Pastikan tidak ada NULL sebelum mengembalikan ke NOT NULL
            DB::statement("UPDATE `borrowings` SET `borrow_date` = CURDATE() WHERE `borrow_date` IS NULL");
            DB::statement("ALTER TABLE `borrowings` MODIFY `borrow_date` DATE NOT NULL");
        }
    }
};
