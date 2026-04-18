@extends('layouts.app')

@section('title', 'Register - Sistem Perpustakaan')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-200 via-gray-400 to-gray-600 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-gray-100 rounded-xl shadow-lg p-8 space-y-6">
        <div class="text-center">
           <div class="mx-auto h-16 w-16 flex items-center justify-center rounded-full bg-gray-200">
                <i class="fas fa-book-open text-amber-800 text-3xl"></i>
            </div>
            <h2 class="mt-4 text-2xl font-bold text-amber-900">Daftar Akun Baru</h2>
            <p class="mt-1 text-sm text-amber-800">Buat akun untuk mengakses sistem perpustakaan</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <!-- Input Nama -->
            <div>
                <input type="text" name="name" placeholder="Nama Lengkap" required
                       class="w-full px-4 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-gray-500 @error('name') border-red-500 @enderror" 
                       value="{{ old('name') }}">
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Input Email -->
            <div>
                <input type="email" name="email" placeholder="Alamat Email" required
                       class="w-full px-4 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-500 @error('email') border-red-500 @enderror" 
                       value="{{ old('email') }}">
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Input Role Hidden -->
            <input type="hidden" name="role" value="siswa">

            <!-- Input Password -->
            <div>
                <input type="password" name="password" placeholder="Kata Sandi" required
                       class="w-full px-4 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-500 @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div>
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Kata Sandi" required
                       class="w-full px-4 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-500">
            </div>

            <!-- Error Validator -->
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Tombol Daftar -->
            <button type="submit"
                    class="w-full py-2 px-4 bg-amber-800 hover:bg-gray-500 text-white font-semibold rounded-lg shadow-md transition duration-200">
                <i class="fas fa-user-plus mr-2"></i> Daftar
            </button>

            <p class="text-center text-sm text-amber-800">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-amber-900 hover:text-amber-700 font-medium">Masuk di sini</a>
            </p>

             <p class="mt-6 text-xs text-amber-700 text-center">
                &copy; {{ date('Y') }} Sistem Perpustakaan SMK NEGERI 1 BANGIL(14)
            </p>
        </form>
    </div>
</div>
@endsection
