@extends('layouts.dashboard')

@section('title', 'Tambah Peminjaman')
@section('page-title', 'Tambah Peminjaman')
@section('page-description', 'Catat peminjaman buku baru')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">

            {{-- Form Pencarian Buku --}}
            <form method="GET" action="{{ route('perpustakawan.borrowings.create') }}" class="mb-4">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">
                    Cari Buku (judul, pengarang, penerbit, atau ISBN)
                </label>
                <div class="flex space-x-2">
                    <input type="text" name="search" id="search"
                           value="{{ request('search') }}"
                           placeholder="Ketik kata kunci..."
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    <input type="hidden" name="user_search" value="{{ request('user_search') }}">
                    <input type="hidden" name="user_id" id="selected_user_id" value="{{ request('user_id') }}">
                    <input type="hidden" name="book_id" id="selected_book_id_search_books" value="{{ request('book_id') }}">
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                        Cari
                    </button>
                </div>
            </form>

            {{-- Form Pencarian User --}}
            <form method="GET" action="{{ route('perpustakawan.borrowings.create') }}" class="mb-4">
                <label for="user_search" class="block text-sm font-medium text-gray-700 mb-1">
                    Cari User (nama, email, NIS, Kode Guru)
                </label>
                <div class="flex space-x-2">
                    <input type="text" name="user_search" id="user_search"
                           value="{{ request('user_search') }}"
                           placeholder="Masukkan nama, email, NIS, atau Kode Guru"
                           class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="user_id" id="selected_user_id_search_users" value="{{ request('user_id') }}">
                    <input type="hidden" name="book_id" id="selected_book_id" value="{{ request('book_id') }}">
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                        Cari User
                    </button>
                </div>
            </form>

            {{-- Form Tambah Peminjaman --}}
            <form method="POST" action="{{ route('perpustakawan.borrowings.store') }}" class="space-y-6">
                @csrf

                {{-- Peminjam --}}
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700">Pilih Peminjam</label>
                    <select name="user_id" id="user_id" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ (string)$user->id === (string)request('user_id') ? 'selected' : '' }}>
                                {{ $user->name }}
                                @php
                                    $idLabel = $user->nis ? 'NIS: '.$user->nis : ($user->teacher_code ? 'Kode Guru: '.$user->teacher_code : null);
                                @endphp
                                @if($idLabel)
                                    ({{ $idLabel }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buku --}}
                <div>
                    <label for="book_id" class="block text-sm font-medium text-gray-700">Pilih Buku</label>
                    <select name="book_id" id="book_id" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm px-3 py-2 focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                        <option value="">-- Pilih Buku --</option>
                        @foreach($books as $book)
                            <option value="{{ $book->id }}" {{ (string)$book->id === (string)request('book_id') ? 'selected' : '' }}>
                                {{ $book->title }} - {{ $book->author }} ({{ $book->publisher }}) [Stok: {{ $book->stock }}]
                            </option>
                        @endforeach
                    </select>

                    @if(request('search') && $books->isEmpty())
                        <p class="text-sm text-red-600 mt-1">Tidak ada buku ditemukan untuk "{{ request('search') }}".</p>
                    @endif
                </div>

                {{-- Tanggal Pinjam --}}
                <div>
                    <label for="borrow_date" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" id="borrow_date"
                           value="{{ old('borrow_date', now()->format('Y-m-d')) }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    <p class="text-xs text-gray-500 mt-1">Bisa diatur ke hari kemarin untuk testing keterlambatan.</p>
                </div>

                {{-- Tanggal Pengembalian --}}
                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700">Tanggal Pengembalian</label>
                    <input type="date" name="due_date" id="due_date"
                           value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm">
                    <p class="text-xs text-gray-500 mt-1">Minimal sama dengan tanggal pinjam. Default +7 hari dari tanggal pinjam. Contoh tanggal: {{ now()->addDays(7)->format('d M Y') }}</p>
                </div>

                {{-- Catatan --}}
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Catatan</label>
                    <textarea name="notes" id="notes" rows="3"
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-primary-500 focus:border-primary-500 sm:text-sm"
                              placeholder="Catatan tambahan (opsional)"></textarea>
                </div>

                {{-- Tombol --}}
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('perpustakawan.borrowings.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-4 py-2 bg-primary-600 text-white rounded-md hover:bg-primary-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<script>
// Sinkronkan pilihan dropdown ke hidden input agar tetap tersimpan saat melakukan pencarian ulang
document.addEventListener('DOMContentLoaded', function () {
    var userSel = document.getElementById('user_id');
    var bookSel = document.getElementById('book_id');
    var hidUserInputs = [document.getElementById('selected_user_id'), document.getElementById('selected_user_id_search_users')].filter(Boolean);
    var hidBookInputs = [document.getElementById('selected_book_id'), document.getElementById('selected_book_id_search_books')].filter(Boolean);

    if (userSel) {
        userSel.addEventListener('change', function () {
            hidUserInputs.forEach(function (inp) { if (inp) inp.value = userSel.value; });
        });
    }
    if (bookSel) {
        bookSel.addEventListener('change', function () {
            hidBookInputs.forEach(function (inp) { if (inp) inp.value = bookSel.value; });
        });
    }
});
</script>
@endsection
