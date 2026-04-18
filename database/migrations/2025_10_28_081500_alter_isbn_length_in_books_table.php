<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan kolom isbn memiliki panjang yang cukup (set ke VARCHAR(20))
        if (Schema::hasTable('books')) {
            $col = DB::selectOne("SELECT CHARACTER_MAXIMUM_LENGTH AS len FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'books' AND COLUMN_NAME = 'isbn'");
            $len = $col->len ?? null;
            if (is_null($len) || (int)$len < 20) {
                DB::statement("ALTER TABLE `books` MODIFY `isbn` VARCHAR(20) NOT NULL");
            }

            // Pastikan ada unique index pada isbn
            $idx = DB::selectOne("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'books' AND COLUMN_NAME = 'isbn' AND NON_UNIQUE = 0");
            if (($idx->cnt ?? 0) == 0) {
                // Tambahkan unique index jika belum ada
                DB::statement("ALTER TABLE `books` ADD UNIQUE KEY `books_isbn_unique` (`isbn`)");
            }
        }
    }

    public function down(): void
    {
        // Tidak mengubah panjang kembali agar aman; opsional: hapus unique index jika ingin
        // if (Schema::hasTable('books')) {
        //     DB::statement("ALTER TABLE `books` DROP INDEX `books_isbn_unique`");
        // }
    }
};
