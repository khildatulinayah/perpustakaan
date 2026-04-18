<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create pustakawan
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'perpustakawan',
        ]);

        // Create guru
        User::create([
            'name' => 'Bu Sadiyah',
            'email' => 'BuSadiyah@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'Pak Wildam',
            'email' => 'PakWildam@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        User::create([
            'name' => 'Pak Shobi',
            'email' => 'PakShobi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // Create siswa
        User::create([
            'name' => 'Novta',
            'email' => 'Novta@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Fadhil',
            'email' => 'Fadhil@gmail.com',
            'password' => Hash::make('Fadhil123'),
            'role' => 'siswa',
        ]);

        User::create([
            'name' => 'Dhiya',
            'email' => 'Dhiya@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        // Create 20 sample books with covers
        $books = [
            [
                'title' => 'Rumus Matematika Dasar',
                'author' => 'Dr. Ahmad Susanto',
                'isbn' => '978-602-123456-7',
                'description' => 'Buku matematika dasar untuk siswa SMK/SMA',
                'stock' => 5,
                'category' => 'Pendidikan',
                'publication_year' => 2021,
                'publisher' => 'SMK NEGERI 1 BANGIL',
                'cover' => 'covers/book1.jpg',
            ],
            [
                'title' => 'Fisika Modern',
                'author' => 'Prof. Dr. Budi Santoso',
                'isbn' => '978-602-123457-8',
                'description' => 'Pengantar fisika modern untuk mahasiswa dan siswa SMA',
                'stock' => 3,
                'category' => 'Sains',
                'publication_year' => 2008,
                'publisher' => 'Gramedia',
                'cover' => 'covers/book2.jpg',
            ],
            [
                'title' => 'Sejarah Indonesia',
                'author' => 'Dr. Siti Aminah',
                'isbn' => '978-602-123458-9',
                'description' => 'Sejarah lengkap Indonesia dari masa pra-kolonial hingga modern',
                'stock' => 4,
                'category' => 'Sejarah',
                'publication_year' => 2021,
                'publisher' => 'Perpustakaan Nasional',
                'cover' => 'covers/book3.jpg',
            ],
            [
                'title' => 'Pemrograman Web dengan Laravel',
                'author' => 'Dhany Ahmad',
                'isbn' => '978-602-123459-0',
                'description' => 'Panduan lengkap pemrograman web dengan PHP dan Laravel 11',
                'stock' => 2,
                'category' => 'Teknologi',
                'publication_year' => 2023,
                'publisher' => 'Gramedia',
                'cover' => 'covers/book4.jpg',
            ],
            [
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'isbn' => '978-602-123460-6',
                'description' => 'Novel inspiratif tentang perjuangan anak-anak di Belitung',
                'stock' => 6,
                'category' => 'Fiksi',
                'publication_year' => 2005,
                'publisher' => 'Bentang Pustaka',
                'cover' => 'covers/book5.jpg',
            ],
            [
                'title' => 'Kimia SMA',
                'author' => 'Ir. Hasan Basri',
                'isbn' => '978-623-456-001-2',
                'description' => 'Buku teks kimia untuk siswa kelas 10-12 SMA',
                'stock' => 4,
                'category' => 'Pendidikan',
                'publication_year' => 2022,
                'publisher' => 'Yrama Widya',
                'cover' => 'covers/book6.jpg',
            ],
            [
                'title' => 'Biologi Manusia',
                'author' => 'Dr. Maya Sari',
                'isbn' => '978-623-456-002-9',
                'description' => 'Pengantar biologi manusia untuk sekolah menengah',
                'stock' => 3,
                'category' => 'Sains',
                'publication_year' => 2020,
                'publisher' => 'Erlangga',
                'cover' => 'covers/book7.jpg',
            ],
            [
                'title' => 'Sejarah Perjuangan Bangsa',
                'author' => 'Prof. Nugroho',
                'isbn' => '978-623-456-003-6',
                'description' => 'Perjuangan kemerdekaan Indonesia 1945',
                'stock' => 5,
                'category' => 'Sejarah',
                'publication_year' => 2019,
                'publisher' => 'Kompas',
                'cover' => 'covers/book8.jpg',
            ],
            [
                'title' => 'Algoritma dan Struktur Data',
                'author' => 'Ir. Budi Darma',
                'isbn' => '978-623-456-004-3',
                'description' => 'Dasar pemrograman algoritma untuk mahasiswa TI',
                'stock' => 2,
                'category' => 'Teknologi',
                'publication_year' => 2022,
                'publisher' => 'Andi',
                'cover' => 'covers/book9.jpg',
            ],
            [
                'title' => 'Habis Gelap Terbitlah Terang',
                'author' => 'R.A. Kartini',
                'isbn' => '978-623-456-005-0',
                'description' => 'Biografi R.A. Kartini pejuang emansipasi wanita',
                'stock' => 4,
                'category' => 'Biografi',
                'publication_year' => 2018,
                'publisher' => 'Bentang Pustaka',
                'cover' => 'covers/book10.jpg',
            ],
            [
                'title' => 'Al-Quran dan Terjemahannya',
                'author' => 'Departemen Agama RI',
                'isbn' => '978-979-456-789-1',
                'description' => 'Al-Quran terjemahan bahasa Indonesia resmi',
                'stock' => 8,
                'category' => 'Agama',
                'publication_year' => 2020,
                'publisher' => 'Departemen Agama RI',
                'cover' => 'covers/book11.jpg',
            ],
            [
                'title' => 'Filsafat Pendidikan',
                'author' => 'Dr. H. M. Yamin',
                'isbn' => '978-979-456-790-7',
                'description' => 'Konsep filsafat pendidikan nasional',
                'stock' => 3,
                'category' => 'Pendidikan',
                'publication_year' => 2017,
                'publisher' => 'Pustaka Pelajar',
                'cover' => 'covers/book12.jpg',
            ],
            [
                'title' => 'Machine Learning Dasar',
                'author' => 'Dr. Eng. Rina Fadilah',
                'isbn' => '978-979-456-791-4',
                'description' => 'Pengantar machine learning dengan Python',
                'stock' => 1,
                'category' => 'Teknologi',
                'publication_year' => 2024,
                'publisher' => 'Informatika',
                'cover' => 'covers/book13.jpg',
            ],
            [
                'title' => 'Cantik Itu Menyakitkan',
                'author' => 'Eka Kurniawan',
                'isbn' => '978-979-456-792-1',
                'description' => 'Novel satir tentang kecantikan dan masyarakat',
                'stock' => 3,
                'category' => 'Fiksi',
                'publication_year' => 2016,
                'publisher' => 'Gramedia Pustaka',
                'cover' => 'covers/book14.jpg',
            ],
            [
                'title' => 'Geografi Indonesia',
                'author' => 'Dr. Haryo Winarso',
                'isbn' => '978-979-456-793-8',
                'description' => 'Geografi fisik dan manusia Indonesia lengkap',
                'stock' => 4,
                'category' => 'Geografi',
                'publication_year' => 2021,
                'publisher' => 'Pusat Kurikulum',
                'cover' => 'covers/book15.jpg',
            ],
            [
                'title' => 'Ekonomi Pembangunan',
                'author' => 'Prof. Dr. Muhammad Arif',
                'isbn' => '978-979-456-794-5',
                'description' => 'Teori dan praktik ekonomi pembangunan Indonesia',
                'stock' => 2,
                'category' => 'Ekonomi',
                'publication_year' => 2023,
                'publisher' => 'Rajawali Pers',
                'cover' => 'covers/book16.jpg',
            ],
            [
                'title' => 'Seni Rupa Indonesia',
                'author' => 'Dr. Hikmat Subagiyo',
                'isbn' => '978-979-456-795-2',
                'description' => 'Sejarah seni rupa tradisional dan kontemporer Indonesia',
                'stock' => 3,
                'category' => 'Seni',
                'publication_year' => 2019,
                'publisher' => 'Media Seni',
                'cover' => 'covers/book17.jpg',
            ],
            [
                'title' => 'Psikologi Pendidikan',
                'author' => 'Prof. Dr. Syamsul Hadi',
                'isbn' => '978-979-456-796-9',
                'description' => 'Psikologi belajar dan pengajaran efektif',
                'stock' => 4,
                'category' => 'Psikologi',
                'publication_year' => 2020,
                'publisher' => 'Remaja Rosdakarya',
                'cover' => 'covers/book18.jpg',
            ],
            [
                'title' => 'Bung Karno Penyambung Lidah Rakyat',
                'author' => 'C. Cimangun',
                'isbn' => '978-979-456-797-6',
                'description' => 'Biografi lengkap Ir. Soekarno presiden pertama RI',
                'stock' => 5,
                'category' => 'Biografi',
                'publication_year' => 2022,
                'publisher' => 'Pustaka Jaya',
                'cover' => 'covers/book19.jpg',
            ],
            [
                'title' => 'Hadits Shahih Bukhari',
                'author' => 'Imam Bukhari',
                'isbn' => '978-979-456-798-3',
                'description' => 'Kumpulan hadits shahih terpercaya',
                'stock' => 7,
                'category' => 'Agama',
                'publication_year' => 2015,
                'publisher' => 'Darus Sunnah',
                'cover' => 'covers/book20.jpg',
            ],
        ];

        foreach ($books as $bookData) {
            Book::create($bookData);
        }

        // Create sample borrowings
        $guru = User::where('role', 'guru')->first();
        $siswa = User::where('role', 'siswa')->first();
        $book1 = Book::first();
        $book2 = Book::skip(1)->first();

        Borrowing::create([
            'user_id' => $guru->id,
            'book_id' => $book1->id,
            'borrow_date' => now()->subDays(5),
            'due_date' => now()->addDays(2),
            'status' => 'borrowed',
            'notes' => 'Untuk persiapan mengajar',
        ]);

        Borrowing::create([
            'user_id' => $siswa->id,
            'book_id' => $book2->id,
            'borrow_date' => now()->subDays(3),
            'due_date' => now()->addDays(4),
            'status' => 'borrowed',
            'notes' => 'Untuk tugas sekolah',
        ]);

        // Create sample overdue borrowing with fine
        Borrowing::create([
            'user_id' => $guru->id,
            'book_id' => $book2->id,
            'borrow_date' => now()->subDays(15),
            'due_date' => now()->subDays(8),
            'status' => 'overdue',
            'notes' => 'Buku terlambat',
            'fine_amount' => 2000,
            'fine_paid' => false,
            'fine_calculated_at' => now()->subDays(1),
        ]);
    }
}
