@extends('layouts.dashboard')

@section('title', 'Dashboard Siswa')
@section('page-title', 'Dashboard Siswa')
@section('page-description', 'Kelola peminjaman buku Anda')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-900">Dashboard Siswa</h2>
    </div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Buku -->
        <div class="bg-gradient-to-br from-blue-400 to-blue-600 text-white rounded-lg shadow-lg p-5 hover:scale-105 transform transition">
            <div class="flex items-center">
                <i class="fas fa-book text-3xl opacity-80"></i>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium">Total Buku</dt>
                        <dd class="text-2xl font-bold">{{ $stats['total_books'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Buku Tersedia -->
        <div class="bg-gradient-to-br from-green-400 to-green-600 text-white rounded-lg shadow-lg p-5 hover:scale-105 transform transition">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-3xl opacity-80"></i>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium">Buku Tersedia</dt>
                        <dd class="text-2xl font-bold">{{ $stats['available_books'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Peminjaman Saya -->
        <div class="bg-gradient-to-br from-pink-400 to-pink-600 text-white rounded-lg shadow-lg p-5 hover:scale-105 transform transition">
            <div class="flex items-center">
                <i class="fas fa-exchange-alt text-3xl opacity-80"></i>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium">Peminjaman Saya</dt>
                        <dd class="text-2xl font-bold">{{ $stats['my_borrowings'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="bg-gradient-to-br from-yellow-400 to-yellow-600 text-white rounded-lg shadow-lg p-5 hover:scale-105 transform transition">
            <div class="flex items-center">
                <i class="fas fa-clock text-3xl opacity-80"></i>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium">Sedang Dipinjam</dt>
                        <dd class="text-2xl font-bold">{{ $stats['active_borrowings'] }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- My Borrowings -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                <i class="fas fa-exchange-alt mr-2 text-pink-600"></i>Peminjaman Saya
            </h3>
            <ul class="divide-y divide-gray-200">
                @forelse($my_borrowings as $borrowing)
                    <li class="py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $borrowing->book->title }}</p>
                            <p class="text-xs text-gray-500">{{ $borrowing->book->author }}</p>
                            <p class="text-xs text-gray-400">
                                Dipinjam: {{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}
                                @if(in_array($borrowing->status, ['borrowed','pending','approved']))
                                    | Jatuh tempo: {{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}
                                @endif
                            </p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($borrowing->status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($borrowing->status === 'approved') bg-blue-100 text-blue-800
                            @elseif($borrowing->status === 'borrowed') bg-green-100 text-green-800
                            @elseif($borrowing->status === 'returned') bg-gray-100 text-gray-800
                            @elseif($borrowing->status === 'overdue' || $borrowing->status === 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ [
                                'pending' => 'Menunggu Persetujuan',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'borrowed' => 'Sedang Dipinjam',
                                'returned' => 'Sudah Dikembalikan',
                                'overdue' => 'Terlambat',
                            ][$borrowing->status] ?? ucfirst($borrowing->status) }}
                        </span>
                    </li>
                @empty
                    <li class="py-3 text-center text-gray-400">Belum ada peminjaman</li>
                @endforelse
            </ul>
            <div class="mt-4 text-right">
                <a href="{{ route('siswa.borrowings.index') }}" class="text-sm text-primary-600 hover:underline">Lihat semua peminjaman →</a>
            </div>
        </div>

        <!-- Recent Books -->
        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
                <i class="fas fa-book mr-2 text-blue-600"></i>Buku Terbaru
            </h3>
            <ul class="divide-y divide-gray-200">
                @forelse($recent_books as $book)
                    <li class="py-3 flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $book->title }}</p>
                            <p class="text-xs text-gray-500">{{ $book->author }}</p>
                            <p class="text-xs text-gray-400">Stok: {{ $book->stock }} | {{ $book->category ?? 'Tidak ada kategori' }}</p>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($book->stock > 0) bg-green-100 text-green-800
                            @else bg-red-100 text-red-800 @endif">
                            {{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}
                        </span>
                    </li>
                @empty
                    <li class="py-3 text-center text-gray-400">Belum ada buku</li>
                @endforelse
            </ul>
            <div class="mt-4 text-right">
                <a href="{{ route('siswa.books.index') }}" class="text-sm text-primary-600 hover:underline">Lihat semua buku →</a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white shadow rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
            <i class="fas fa-bolt mr-2 text-yellow-600"></i>Aksi Cepat
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <a href="{{ route('siswa.books.index') }}" 
               class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-search text-2xl text-primary-600 mr-3"></i>
                <div>
                    <h4 class="font-medium text-gray-900">Cari Buku</h4>
                    <p class="text-sm text-gray-500">Jelajahi koleksi buku yang tersedia</p>
                </div>
            </a>
            
            <a href="{{ route('siswa.borrowings.index') }}" 
               class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                <i class="fas fa-list text-2xl text-green-600 mr-3"></i>
                <div>
                    <h4 class="font-medium text-gray-900">Lihat Peminjaman</h4>
                    <p class="text-sm text-gray-500">Kelola peminjaman Anda</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
