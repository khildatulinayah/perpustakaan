@extends('layouts.dashboard')

@section('title', 'Daftar Peminjaman')
@section('page-title', 'Daftar Peminjaman')
@section('page-description', 'Kelola peminjaman buku')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="w-full border-2 border-gold bg-yellow-50 rounded-md px-4 py-3">
        <div class="flex justify-between items-start md:items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">
                    @if(auth()->user()->isPerpustakawan())
                        Semua Peminjaman
                    @else
                        Peminjaman Saya
                    @endif
                </h3>
                <p class="text-sm text-gray-600">
                    @if(auth()->user()->isPerpustakawan())
                        Kelola semua peminjaman dalam sistem
                    @else
                        Kelola peminjaman buku Anda
                    @endif
                </p>
            </div>
            @if(auth()->user()->isPerpustakawan())
                <a href="{{ route('pustakawan.borrowings.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Peminjaman
                </a>
            @endif
        </div>
    </div>

    <!-- Recap Cards -->
    @isset($recap)
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
            $baseRoute = auth()->user()->isPerpustakawan() ? route('pustakawan.borrowings.index') : (auth()->user()->isGuru() ? route('guru.borrowings.index') : route('siswa.borrowings.index'));
        @endphp
        <a href="{{ $baseRoute }}" class="block rounded-lg border border-gray-300 bg-gray-50 p-3 hover:shadow-md transition">
            <p class="text-xs text-gray-600">Semua</p>
            <p class="text-xl font-bold text-gray-900">{{ $recap['all'] ?? 0 }}</p>
        </a>
        <a href="{{ $baseRoute }}?status=pending" class="block rounded-lg border border-yellow-300 bg-yellow-50 p-3 hover:shadow-md transition">
            <p class="text-xs text-yellow-700">Menunggu</p>
            <p class="text-xl font-bold text-yellow-900">{{ $recap['pending'] ?? 0 }}</p>
        </a>
        <a href="{{ $baseRoute }}?status=approved" class="block rounded-lg border border-blue-300 bg-blue-50 p-3 hover:shadow-md transition">
            <p class="text-xs text-blue-700">Disetujui</p>
            <p class="text-xl font-bold text-blue-900">{{ $recap['approved'] ?? 0 }}</p>
        </a>
        <a href="{{ $baseRoute }}?status=borrowed" class="block rounded-lg border border-green-300 bg-green-50 p-3 hover:shadow-md transition">
            <p class="text-xs text-green-700">Sedang Dipinjam</p>
            <p class="text-xl font-bold text-green-900">{{ $recap['borrowed'] ?? 0 }}</p>
        </a>
        <a href="{{ $baseRoute }}?status=returned" class="block rounded-lg border border-gray-300 bg-gray-50 p-3 hover:shadow-md transition">
            <p class="text-xs text-gray-700">Sudah Dikembalikan</p>
            <p class="text-xl font-bold text-gray-900">{{ $recap['returned'] ?? 0 }}</p>
        </a>
        <a href="{{ $baseRoute }}?status=overdue" class="block rounded-lg border border-red-300 bg-red-50 p-3 hover:shadow-md transition">
            <p class="text-xs text-red-700">Terlambat</p>
            <p class="text-xl font-bold text-red-900">{{ $recap['overdue'] ?? 0 }}</p>
        </a>
    </div>
    @endisset

    <!-- Search and Filter -->
    <div class="bg-white p-4 rounded-lg shadow">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari berdasarkan nama user atau judul buku..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500">
            </div>
            <div class="flex gap-2 items-center">
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Sudah Dikembalikan</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Terlambat</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <i class="fas fa-search"></i>
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ request()->url() }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Borrowings Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($borrowings as $borrowing)
                <li class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-book text-primary-600 text-xl"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-3">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        {{ $borrowing->book->title }}
                                    </h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @switch($borrowing->status)
                                            @case('pending') bg-yellow-100 text-yellow-800 @break
                                            @case('approved') bg-blue-100 text-blue-800 @break
                                            @case('rejected') bg-red-100 text-red-800 @break
                                            @case('borrowed') bg-green-100 text-green-800 @break
                                            @case('returned') bg-gray-100 text-gray-800 @break
                                            @case('overdue') bg-red-100 text-red-800 @break
                                            @default bg-gray-100 text-gray-800
                                        @endswitch">
                                        {{ [
                                            'pending' => 'Menunggu Persetujuan',
                                            'approved' => 'Disetujui',
                                            'rejected' => 'Ditolak',
                                            'borrowed' => 'Sedang Dipinjam',
                                            'returned' => 'Sudah Dikembalikan',
                                            'overdue' => 'Terlambat',
                                        ][$borrowing->status] ?? ucfirst($borrowing->status) }}
                                    </span>
                                    @if($borrowing->status === 'overdue')
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700 border border-red-200">
                                            Terlambat {{ $borrowing->overdueDays() }} hari
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $borrowing->user->name }} ({{ ucfirst($borrowing->user->role) }})
                                </p>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-calendar mr-1"></i>
                                    @if($borrowing->status === 'borrowed')
                                        Dipinjam: {{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}
                                        | Jatuh tempo: {{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}
                                        @if($borrowing->return_date)
                                            | Dikembalikan: {{ $borrowing->return_date->format('d M Y') }}
                                        @endif
                                    @elseif($borrowing->status === 'returned')
                                        Dipinjam: {{ $borrowing->borrow_date ? $borrowing->borrow_date->format('d M Y') : '-' }}
                                        | Dikembalikan: {{ $borrowing->return_date ? $borrowing->return_date->format('d M Y') : '-' }}
                                    @elseif($borrowing->status === 'approved')
                                        Disetujui: {{ optional($borrowing->updated_at)->format('d M Y') }}
                                        @if($borrowing->due_date)
                                            | Jatuh tempo: {{ $borrowing->due_date->format('d M Y') }}
                                        @endif
                                    @elseif($borrowing->status === 'pending')
                                        Menunggu persetujuan sejak {{ optional($borrowing->created_at)->format('d M Y') }}
                                    @elseif($borrowing->status === 'rejected')
                                        Ditolak: {{ optional($borrowing->updated_at)->format('d M Y') }}
                                    @elseif($borrowing->status === 'overdue')
                                        Terlambat sejak {{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}
                                    @else
                                        -
                                    @endif
                                </p>
                                @if($borrowing->fine_amount > 0)
                                    <p class="text-sm text-red-600 font-medium">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Denda: Rp {{ number_format($borrowing->fine_amount, 0, ',', '.') }}
                                        @if($borrowing->fine_paid)
                                            <span class="text-green-600">(Lunas)</span>
                                        @else
                                            <span class="text-red-600">(Belum Lunas)</span>
                                        @endif
                                    </p>
                                @endif
                                @if($borrowing->notes)
                                    <p class="text-sm text-gray-500 mt-1">
                                        <i class="fas fa-sticky-note mr-1"></i>
                                        {{ $borrowing->notes }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            @if(auth()->user()->isPerpustakawan() && $borrowing->status === 'pending')
                                <form method="POST" action="{{ route('pustakawan.borrowings.approve', $borrowing->id) }}" class="inline" onsubmit="return confirm('Setujui peminjaman ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-800" title="Setujui">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('pustakawan.borrowings.reject', $borrowing->id) }}" class="inline" onsubmit="return confirm('Tolak peminjaman ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-red-600 hover:text-red-800" title="Tolak">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            @endif

                            @if(auth()->user()->isPerpustakawan() && $borrowing->status === 'approved')
                                <form method="POST" action="{{ route('pustakawan.borrowings.start', $borrowing->id) }}" class="inline" onsubmit="return confirm('Mulai peminjaman ini?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-blue-600 hover:text-blue-800" title="Mulai Pinjam">
                                        <i class="fas fa-play"></i>
                                    </button>
                                </form>
                            @endif

                            @if($borrowing->status === 'borrowed')
                                @if(auth()->user()->isPerpustakawan())
                                    <a href="{{ route('pustakawan.borrowings.edit', $borrowing) }}" 
                                       class="text-yellow-600 hover:text-yellow-800">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif
                                
                                @if(auth()->user()->isPerpustakawan() || $borrowing->user_id === auth()->id())
                                    @php
                                        $returnRoute = auth()->user()->isPerpustakawan() ? 
                                            route('pustakawan.borrowings.return', $borrowing) : 
                                            (auth()->user()->isGuru() ? 
                                                route('guru.borrowings.return', $borrowing) : 
                                                route('siswa.borrowings.requestReturn', $borrowing));
                                    @endphp
                                    <form method="POST" action="{{ $returnRoute }}" 
                                          class="inline" onsubmit="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-green-600 hover:text-green-800">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif
                            
                            @if($borrowing->fine_amount > 0 && !$borrowing->fine_paid)
                                @if(auth()->user()->isPerpustakawan())
                                    @php $payFineRoute = route('pustakawan.borrowings.pay-fine', $borrowing); @endphp
                                @elseif(auth()->user()->isGuru())
                                    @php $payFineRoute = route('guru.borrowings.pay-fine', $borrowing); @endphp
                                @else
                                    @php $payFineRoute = null; @endphp
                                @endif
                                @if($payFineRoute)
                                    <form method="POST" action="{{ $payFineRoute }}" 
                                          class="inline" onsubmit="return confirm('Apakah Anda yakin ingin membayar denda Rp {{ number_format($borrowing->fine_amount, 0, ',', '.') }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:text-blue-800" title="Bayar Denda">
                                            <i class="fas fa-credit-card"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif
                            
                            @if(auth()->user()->isPerpustakawan())
                                <a href="{{ route('pustakawan.borrowings.show', $borrowing) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <form method="POST" action="{{ route('pustakawan.borrowings.destroy', $borrowing) }}" 
                                      class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus peminjaman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-12 text-center">
                    <i class="fas fa-exchange-alt text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada peminjaman</h3>
                    <p class="text-gray-500">
                        @if(auth()->user()->isPerpustakawan())
                            Belum ada peminjaman dalam sistem.
                        @else
                            Anda belum meminjam buku apapun.
                        @endif
                    </p>
                    @if(auth()->user()->isPerpustakawan())
                        <a href="{{ route('pustakawan.borrowings.create') }}" 
                           class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                            <i class="fas fa-plus mr-2"></i>
                            Tambah Peminjaman Pertama
                        </a>
                    @endif
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    @if($borrowings->hasPages())
        <div class="mt-6">
            {{ $borrowings->links() }}
        </div>
    @endif
</div>
@endsection