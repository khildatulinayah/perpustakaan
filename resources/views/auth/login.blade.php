@extends('layouts.app')

@section('title', 'Login - Sistem Perpustakaan')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-200 via-gray-400 to-gray-600 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-gray-100 rounded-xl shadow-lg p-8 space-y-6">
        <div class="text-center">
            <div class="mx-auto h-16 w-16 flex items-center justify-center rounded-full bg-gray-200">
                <i class="fas fa-book-open text-amber-800 text-3xl"></i>
            </div>
            <h2 class="mt-4 text-2xl font-bold text-amber-900">Sistem Perpustakaan</h2>
            <p class="mt-1 text-sm text-amber-800">Silakan masuk ke akun Anda</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <input type="email" name="email" placeholder="Alamat email" required
                       class="w-full px-4 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-500 @error('email') border-red-500 @enderror"
                       value="{{ old('email') }}">
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <input type="password" name="password" placeholder="Kata sandi" required
                       class="w-full px-4 py-2 border border-amber-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-500 @error('password') border-red-500 @enderror">
                @error('password') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit"
                    class="w-full py-2 px-4 bg-amber-800 hover:bg-gray-500 text-white font-semibold rounded-lg shadow-md transition duration-200">
                <i class="fas fa-lock mr-2"></i> Masuk
            </button>

            <p class="text-center text-sm text-amber-800">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-amber-900 hover:text-amber-700 font-medium">Daftar di sini</a>
            </p>

            <p class="mt-6 text-xs text-amber-700 text-center">
                &copy; {{ date('Y') }} Sistem Perpustakaan SMK NEGERI 1 BANGIL(14)
            </p>
        </form>
    </div>
</div>
@endsection
