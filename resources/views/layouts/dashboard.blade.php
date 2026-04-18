<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Sistem Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        navy: "#0b1e33",
                        darkblue: "#112b4a",
                        gold: "#f4c542",
                        graylight: "#f8f9fa",
                        graydark: "#1f2937",
                        primary: {
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                        },
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-graylight font-sans">
    <div class="flex h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-navy to-darkblue text-white shadow-xl flex flex-col">
            <div class="p-6 border-b border-gold/30">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-book-open text-2xl text-gold"></i>
                    <h1 class="text-xl font-bold tracking-wide">Perpustakaan</h1>
                </div>
            </div>

            <nav class="flex-1 overflow-y-auto mt-4">
                <p class="px-6 text-xs text-gold uppercase mb-2 font-semibold">Menu</p>

                @if(auth()->user()->isPerpustakawan())
                    <a href="{{ route('pustakawan.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('pustakawan.dashboard') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3 text-gold"></i> Dashboard
                    </a>
                    <a href="{{ route('pustakawan.books.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition text-base font-medium {{ request()->routeIs('pustakawan.books.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-book mr-3 text-gold"></i> Kelola Buku
                    </a>
                    <a href="{{ route('pustakawan.borrowings.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition text-base font-medium {{ request()->routeIs('pustakawan.borrowings.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-exchange-alt mr-3 text-gold"></i> Peminjaman
                    </a>
                    @php
                        $fineRoute = \Illuminate\Support\Facades\Route::has('pustakawan.fines.index')
                            ? route('pustakawan.fines.index')
                            : (route('pustakawan.borrowings.index') . '?status=overdue');
                    @endphp
                    <a href="{{ $fineRoute }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->is('*fines*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-receipt mr-3 text-gold"></i> Denda
                    </a>
                    <a href="{{ route('pustakawan.users.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition text-base font-medium {{ request()->routeIs('pustakawan.users.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-users mr-3 text-gold"></i> Kelola User
                    </a>
                @elseif(auth()->user()->isGuru())
                    <a href="{{ route('guru.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('guru.dashboard') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3 text-gold"></i> Dashboard
                    </a>
                    <a href="{{ route('guru.books.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('guru.books.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-book mr-3 text-gold"></i> Katalog Buku
                    </a>
                    <a href="{{ route('guru.borrowings.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('guru.borrowings.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-exchange-alt mr-3 text-gold"></i> Peminjaman Saya
                    </a>
                    @php
                        $fineRouteGuru = \Illuminate\Support\Facades\Route::has('guru.fines.index')
                            ? route('guru.fines.index')
                            : (route('guru.borrowings.index') . '?status=overdue');
                    @endphp
                    <a href="{{ $fineRouteGuru }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->is('*fines*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-receipt mr-3 text-gold"></i> Denda
                    </a>
                @else
                    <a href="{{ route('siswa.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('siswa.dashboard') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-tachometer-alt mr-3 text-gold"></i> Dashboard
                    </a>
                    <a href="{{ route('siswa.books.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('siswa.books.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-book mr-3 text-gold"></i> Katalog Buku
                    </a>
                    <a href="{{ route('siswa.borrowings.index') }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->routeIs('siswa.borrowings.*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-exchange-alt mr-3 text-gold"></i> Peminjaman Saya
                    </a>
                    @php
                        $fineRouteSiswa = \Illuminate\Support\Facades\Route::has('siswa.fines.index')
                            ? route('siswa.fines.index')
                            : (route('siswa.borrowings.index') . '?status=overdue');
                    @endphp
                    <a href="{{ $fineRouteSiswa }}" class="flex items-center px-6 py-3 hover:bg-gold/20 transition {{ request()->is('*fines*') ? 'bg-gold/20 border-l-4 border-gold' : '' }}">
                        <i class="fas fa-receipt mr-3 text-gold"></i> Denda
                    </a>
                @endif
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-visible">

            <!-- Header -->
            <header class="bg-gradient-to-r from-[#1b3a66] via-[#234d86] to-[#1b3a66] text-white shadow-md border-b-4 border-gold">
                <div class="flex items-center justify-between px-6 py-6">
                    <div>
                        <div class="inline-flex items-center gap-3 px-4 py-3 rounded-xl border border-gold bg-gold/10">
                            <i class="fas fa-hand-sparkles text-gold"></i>
                            <span class="text-2xl sm:text-3xl font-extrabold text-white">Selamat datang, {{ auth()->user()->name }}!</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative group">
                            <button class="flex items-center space-x-2 focus:outline-none">
                                <div class="w-10 h-10 rounded-full bg-gold flex items-center justify-center text-navy font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <div class="text-left hidden sm:block text-white">
                                    <p class="text-sm font-semibold">{{ auth()->user()->name }}</p>
                                    @php $roleLabel = auth()->user()->isPerpustakawan() ? 'pustakawan' : auth()->user()->role; @endphp
                                    <p class="text-xs text-gray-200 capitalize">{{ $roleLabel }}</p>
                                </div>
                                <i class="fas fa-chevron-down text-gray-200"></i>
                            </button>

                            <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-lg shadow-lg border border-gray-200 opacity-0 group-hover:opacity-100 group-hover:visible invisible transition-all duration-200 z-50">
                                <div class="px-4 py-3 border-b">
                                    <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-6 bg-graylight">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
