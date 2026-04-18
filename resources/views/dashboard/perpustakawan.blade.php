@extends('layouts.dashboard')

@section('title', 'Dashboard Pustakawan')
@section('page-title', 'Dashboard Pustakawan')
@section('page-description', 'Kelola sistem perpustakaan dengan mudah')

@section('content')
<div class="space-y-6">
    <div class="w-full border-2 border-gold bg-yellow-50 rounded-md px-4 py-3">
        <h2 class="text-2xl font-semibold text-gray-900">Dashboard Admin</h2>
    </div>
    
    <!-- Stats Cards Modern -->
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6">
    <a href="{{ route('pustakawan.books.index') }}" class="block group h-full">
    <div class="bg-gradient-to-r from-blue-400 to-blue-600 text-white rounded-2xl shadow-2xl p-6 group-hover:scale-105 transform transition h-full">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-base font-semibold">Total Buku</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['total_books'] }}</p>
            </div>
            <i class="fas fa-book text-5xl opacity-80"></i>
        </div>
    </div>
    </a>

    <a href="{{ route('pustakawan.users.index') }}" class="block group h-full">
    <div class="bg-gradient-to-r from-green-400 to-green-600 text-white rounded-2xl shadow-2xl p-6 group-hover:scale-105 transform transition h-full">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-base font-semibold">Total User</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['total_users'] }}</p>
            </div>
            <i class="fas fa-users text-5xl opacity-80"></i>
        </div>
    </div>
    </a>

    <a href="{{ route('pustakawan.borrowings.index') }}" class="block group h-full">
    <div class="bg-gradient-to-r from-yellow-400 to-yellow-600 text-white rounded-2xl shadow-2xl p-6 group-hover:scale-105 transform transition h-full">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-base font-semibold">Total Peminjaman</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['total_borrowings'] }}</p>
            </div>
            <i class="fas fa-exchange-alt text-5xl opacity-80"></i>
        </div>
    </div>
    </a>

    <a href="{{ route('pustakawan.borrowings.index') }}?status=borrowed" class="block group h-full">
    <div class="bg-gradient-to-r from-purple-400 to-purple-600 text-white rounded-2xl shadow-2xl p-6 group-hover:scale-105 transform transition h-full">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-base font-semibold">Sedang Dipinjam</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['active_borrowings'] }}</p>
            </div>
            <i class="fas fa-clock text-5xl opacity-80"></i>
        </div>
    </div>
    </a>

    @php
        $finesIndex = \Illuminate\Support\Facades\Route::has('pustakawan.fines.index')
            ? route('pustakawan.fines.index')
            : (route('pustakawan.borrowings.index') . '?status=overdue');
    @endphp
    <a href="{{ $finesIndex }}" class="block group h-full">
    <div class="bg-gradient-to-r from-red-400 to-red-600 text-white rounded-2xl shadow-2xl p-6 group-hover:scale-105 transform transition h-full">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-base font-semibold">Terlambat</p>
                <p class="text-3xl font-extrabold mt-2">{{ $stats['overdue_borrowings'] }}</p>
            </div>
            <i class="fas fa-exclamation-triangle text-5xl opacity-80"></i>
        </div>
    </div>
    </a>

    

    

</div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Borrowings -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                    <i class="fas fa-exchange-alt mr-2 text-yellow-600"></i>
                    Peminjaman Terbaru
                </h3>
                <div class="flow-root">
                    <ul class="-my-5 divide-y divide-gray-200">
                        @forelse($recent_borrowings as $borrowing)
                            <li class="py-4 flex items-center space-x-4">
                                <i class="fas fa-book text-blue-600"></i>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">
                                        {{ $borrowing->book->title }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        Dipinjam oleh {{ $borrowing->user->name }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}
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
                            <li class="py-4 text-center text-gray-500">Belum ada peminjaman</li>
                        @endforelse
                    </ul>
                </div>
                <div class="mt-4">
                    <a href="{{ route('pustakawan.borrowings.index') }}" class="text-sm text-yellow-600 hover:text-yellow-700">
                        Lihat semua peminjaman →
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Books -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                    <i class="fas fa-book mr-2 text-blue-600"></i>
                    Buku Terbaru
                </h3>
                <div class="flow-root">
                    <ul class="-my-5 divide-y divide-gray-200">
                        @forelse($recent_books as $book)
                            <li class="py-4 flex items-center space-x-4">
                                <i class="fas fa-book text-blue-600"></i>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $book->title }}</p>
                                    <p class="text-sm text-gray-500">{{ $book->author }}</p>
                                    <p class="text-xs text-gray-400">
                                        Stok: {{ $book->stock }} | {{ $book->category ?? 'Tidak ada kategori' }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($book->stock > 0) bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ $book->stock > 0 ? 'Tersedia' : 'Habis' }}
                                </span>
                            </li>
                        @empty
                            <li class="py-4 text-center text-gray-500">Belum ada buku</li>
                        @endforelse
                    </ul>
                </div>
                <div class="mt-4">
                    <a href="{{ route('pustakawan.books.index') }}" class="text-sm text-blue-600 hover:text-blue-700">
                        Lihat semua buku →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">
                <i class="fas fa-bolt mr-2 text-purple-600"></i>
                Aksi Cepat
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('pustakawan.books.create') }}" 
                   class="flex items-center p-4 border border-blue-200 rounded-lg hover:bg-blue-50 transition-colors">
                    <i class="fas fa-plus-circle text-2xl text-blue-600 mr-3"></i>
                    <div>
                        <h4 class="font-medium text-gray-900">Tambah Buku</h4>
                        <p class="text-sm text-gray-500">Tambahkan buku baru ke koleksi</p>
                    </div>
                </a>
                
                <a href="{{ route('pustakawan.borrowings.create') }}" 
                   class="flex items-center p-4 border border-yellow-200 rounded-lg hover:bg-yellow-50 transition-colors">
                    <i class="fas fa-exchange-alt text-2xl text-yellow-600 mr-3"></i>
                    <div>
                        <h4 class="font-medium text-gray-900">Tambah Peminjaman</h4>
                        <p class="text-sm text-gray-500">Catat peminjaman buku baru</p>
                    </div>
                </a>
                
                <a href="{{ route('pustakawan.users.create') }}" 
                   class="flex items-center p-4 border border-green-200 rounded-lg hover:bg-green-50 transition-colors">
                    <i class="fas fa-user-plus text-2xl text-green-600 mr-3"></i>
                    <div>
                        <h4 class="font-medium text-gray-900">Tambah User</h4>
                        <p class="text-sm text-gray-500">Daftarkan user baru</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
