@extends('layouts.dashboard')

@section('title', 'Daftar Buku')
@section('page-title', 'Daftar Buku')
@section('page-description', 'Kelola koleksi buku perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Header Actions -->
    <div class="w-full border-2 border-gold bg-yellow-50 rounded-md px-4 py-3">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Koleksi Buku</h3>
                <p class="text-sm text-gray-700">Kelola semua buku dalam koleksi perpustakaan</p>
            </div>
            
            @if(auth()->user()->isPerpustakawan())
                <a href="{{ route('pustakawan.books.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Buku
                </a>
            @endif
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="bg-white p-4 rounded-lg shadow">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Cari berdasarkan judul, penulis, atau ISBN..." 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500">
            </div>
            <div class="flex gap-2">
                <select name="category" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Semua Kategori</option>
                    <option value="Fiksi" {{ request('category') == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                    <option value="Non-Fiksi" {{ request('category') == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                    <option value="Pendidikan" {{ request('category') == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                    <option value="Teknologi" {{ request('category') == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                    <option value="Sejarah" {{ request('category') == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                </select>
                <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <i class="fas fa-search"></i>
                </button>
                @if(request()->hasAny(['search', 'category']))
                    <a href="{{ route('pustakawan.books.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Books Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
        @forelse($books as $book)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                
                <!-- Cover Buku -->
                @if($book->cover) 
                    <img src="{{ asset('storage/' . $book->cover) }}" 
                         alt="{{ $book->title }}" 
                         class="w-full h-96 object-contain bg-gray-50">
                @else
                    <div class="w-full h-96 bg-gray-200 flex items-center justify-center text-gray-500">
                        <i class="fas fa-book text-4xl"></i>
                    </div>
                @endif

                <div class="p-4">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-book text-primary-600 text-xl"></i>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($book->available_stock > 0) bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ $book->available_stock > 0 ? 'Tersedia' : 'Habis' }}
                            </span>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-gray-500">Stok: {{ max($book->available_stock, 0) }}</p>
                        </div>
                    </div>
                    
                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                        {{ $book->title }}
                    </h3>
                    
                    <p class="text-sm text-gray-600 mb-2">
                        <i class="fas fa-user mr-1"></i>
                        {{ $book->author }}
                    </p>
                    
                    @if($book->category)
                        <p class="text-sm text-gray-500 mb-2">
                            <i class="fas fa-tag mr-1"></i>
                            {{ $book->category }}
                        </p>
                    @endif
                    
                    @if($book->publication_year)
                        <p class="text-sm text-gray-500 mb-2">
                            <i class="fas fa-calendar mr-1"></i>
                            {{ $book->publication_year }}
                        </p>
                    @endif

                    <!-- Tanggal dibuat & diperbarui -->
                    <p class="text-xs text-gray-400">
                        <i class="fas fa-clock mr-1"></i>
                        Ditambahkan: {{ $book->created_at->format('d M Y H:i') }}
                    </p>
                    <p class="text-xs text-gray-400 mb-4">
                        <i class="fas fa-edit mr-1"></i>
                        Diperbarui: {{ $book->updated_at->format('d M Y H:i') }}
                    </p>
                    
                    @if($book->description)
                        <p class="text-sm text-gray-600 mb-4 line-clamp-3">
                            {{ Str::limit($book->description, 100) }}
                        </p>
                    @endif
                    
                    <div class="flex justify-between items-center">
                        @php
                            $showRoute = auth()->user()->isPerpustakawan() ? 
                                route('pustakawan.books.show', $book) : 
                                (auth()->user()->isGuru() ? 
                                    route('guru.books.show', $book) : 
                                    route('siswa.books.show', $book));
                        @endphp
                        <a href="{{ $showRoute }}" 
                           class="text-primary-600 hover:text-primary-800 text-sm font-medium">
                            Lihat Detail
                        </a>
                        
                        @if(auth()->user()->isPerpustakawan())
                            <div class="flex space-x-2">
                                <a href="{{ route('pustakawan.books.edit', $book) }}" 
                                   class="text-yellow-600 hover:text-yellow-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('pustakawan.books.destroy', $book) }}" 
                                      class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <i class="fas fa-book text-4xl text-gray-400 mb-4"></i>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada buku</h3>
                <p class="text-gray-500">Belum ada buku dalam koleksi perpustakaan.</p>
                @if(auth()->user()->isPerpustakawan())
                    <a href="{{ route('pustakawan.books.create') }}" 
                       class="mt-4 inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Buku Pertama
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($books->hasPages())
        <div class="mt-6">
            {{ $books->links() }}
        </div>
    @endif
</div>
@endsection
