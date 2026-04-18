@extends('layouts.dashboard')

@section('title', 'Denda')
@section('page-title', 'Daftar Denda')
@section('page-description', 'Ringkasan denda peminjaman buku')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="w-full border-2 border-gold bg-yellow-50 rounded-md px-4 py-3">
        <div class="flex justify-between items-start md:items-center">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Denda Peminjaman</h3>
                <p class="text-sm text-gray-700">Daftar denda yang belum atau sudah dibayarkan</p>
                <p class="text-xs text-gray-600 mt-1">Kebijakan: Denda Rp2.000 per hari setelah melewati jatuh tempo.</p>
            </div>
            @if(auth()->user()->isPerpustakawan())
                @php
                    $prefix = request()->routeIs('pustakawan.*') ? 'pustakawan' : (request()->routeIs('perpustakawan.*') ? 'perpustakawan' : 'pustakawan');
                @endphp
                <form method="POST" action="{{ route($prefix.'.fines.recalc-all') }}" class="mt-2 md:mt-0">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex items-center px-3 py-2 text-sm rounded bg-blue-600 text-white hover:bg-blue-700">
                        <i class="fas fa-sync mr-2"></i> Rehitung Semua
                    </button>
                </form>
            @endif
        </div>
    </div>

    @isset($recap)
    <!-- Recap Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        <div class="rounded-lg border border-yellow-300 bg-yellow-50 p-3">
            <p class="text-xs text-yellow-700">Terlambat</p>
            <p class="text-xl font-bold text-yellow-900">{{ $recap['overdue'] ?? 0 }}</p>
        </div>
        <div class="rounded-lg border border-blue-300 bg-blue-50 p-3">
            <p class="text-xs text-blue-700">Total Denda</p>
            <p class="text-xl font-bold text-blue-900">Rp {{ number_format($recap['total_fine'] ?? 0, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-lg border border-green-300 bg-green-50 p-3">
            <p class="text-xs text-green-700">Sudah Dibayar</p>
            <p class="text-xl font-bold text-green-900">{{ $recap['paid'] ?? 0 }}</p>
        </div>
        <div class="rounded-lg border border-red-300 bg-red-50 p-3">
            <p class="text-xs text-red-700">Belum Dibayar</p>
            <p class="text-xl font-bold text-red-900">{{ $recap['unpaid'] ?? 0 }}</p>
        </div>
    </div>
    @endisset

    @isset($perUser)
    <!-- Per-User Summary Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-200">
            <h4 class="text-sm font-medium text-gray-900">Rincian Denda per User</h4>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peran</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Overdue</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Hari Terlambat</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Denda</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Sudah Dibayar</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Belum Dibayar</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Belum Dibayar</th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($perUser as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-900">{{ $row['name'] }}</td>
                            <td class="px-4 py-2 text-sm text-gray-600">{{ ucfirst($row['role']) }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $row['overdue_count'] }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ (int) ($row['overdue_days'] ?? 0) }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 text-right">Rp {{ number_format($row['total_fine'], 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $row['paid_count'] }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $row['unpaid_count'] }}</td>
                            <td class="px-4 py-2 text-sm text-gray-900 text-right">Rp {{ number_format($row['unpaid_amount'], 0, ',', '.') }}</td>
                            <td class="px-4 py-2 text-sm text-right">
                                <a href="{{ request()->url() }}?search={{ urlencode($row['name']) }}" class="px-3 py-1 rounded bg-primary-600 text-white hover:bg-primary-700">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">Tidak ada data denda per user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endisset

    <!-- Search and Filter -->
    <div class="bg-white p-4 rounded-lg shadow">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama user atau judul buku..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500">
            </div>
            <div class="flex gap-2">
                <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500">
                    <option value="">Semua Status</option>
                    <option value="unpaid" {{ request('status') == 'unpaid' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Lunas</option>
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

    <!-- Fines List -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($borrowings as $borrowing)
                <li class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="flex-shrink-0">
                                <i class="fas fa-receipt text-primary-600 text-xl"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center space-x-3">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">
                                        {{ $borrowing->book->title }}
                                    </h4>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $borrowing->fine_paid ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $borrowing->fine_paid ? 'Lunas' : 'Belum Lunas' }}
                                    </span>
                                </div>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-user mr-1"></i>
                                    {{ $borrowing->user->name }} ({{ ucfirst($borrowing->user->role) }})
                                </p>
                                <p class="text-sm text-gray-500">
                                    <i class="fas fa-calendar mr-1"></i>
                                    Jatuh tempo: {{ $borrowing->due_date ? $borrowing->due_date->format('d M Y') : '-' }}
                                    @if($borrowing->return_date)
                                        | Dikembalikan: {{ $borrowing->return_date->format('d M Y') }}
                                    @endif
                                @if(auth()->user()->isPerpustakawan())
                                    @php
                                        $prefix = request()->routeIs('pustakawan.*') ? 'pustakawan' : (request()->routeIs('perpustakawan.*') ? 'perpustakawan' : 'pustakawan');
                                    @endphp
                                    <div class="mt-2 flex items-center gap-2 flex-wrap">
                                        <form method="POST" action="{{ route($prefix.'.fines.recalc', $borrowing->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="px-2 py-1 text-xs rounded bg-blue-600 text-white hover:bg-blue-700">Rehitung Denda</button>
                                        </form>
                                        @php
                                            $remainForReturn = (int)($borrowing->remaining_fine ?? max(0, (int)($borrowing->fine_amount ?? 0) - (float)($borrowing->fine_paid_amount ?? 0)));
                                        @endphp
                                        @if($borrowing->status !== 'returned' && $remainForReturn === 0)
                                            <form method="POST" action="{{ route($prefix.'.borrowings.return', $borrowing->id) }}" onsubmit="return confirm('Tandai buku ini sebagai dikembalikan? Stok akan kembali.');">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="px-2 py-1 text-xs rounded bg-indigo-600 text-white hover:bg-indigo-700">Kembalikan</button>
                                            </form>
                                        @endif
                                        @php
                                            $remainAmt = (int)($borrowing->remaining_fine ?? max(0, (int)($borrowing->fine_amount ?? 0) - (float)($borrowing->fine_paid_amount ?? 0)));
                                        @endphp
                                        @if($remainAmt > 0)
                                            <form method="POST" action="{{ route($prefix.'.fines.pay-partial', $borrowing->id) }}" class="flex items-center gap-1">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="amount" min="1" step="100" placeholder="Nominal"
                                                       class="px-2 py-1 text-xs border rounded w-28" required>
                                                <button type="submit" class="px-2 py-1 text-xs rounded bg-purple-600 text-white hover:bg-purple-700">Bayar sebagian</button>
                                            </form>
                                        @endif
                                        @if($borrowing->fine_amount > 0)
                                            @if($borrowing->fine_paid)
                                                <form method="POST" action="{{ route($prefix.'.fines.unpay', $borrowing->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-2 py-1 text-xs rounded bg-yellow-600 text-white hover:bg-yellow-700">Tandai Belum Dibayar</button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route($prefix.'.fines.pay', $borrowing->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-2 py-1 text-xs rounded bg-green-600 text-white hover:bg-green-700">Tandai Lunas</button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                @endif
                                </p>
                                @if(($borrowing->days_late ?? 0) > 0 || $borrowing->status === 'overdue')
                                    <p class="text-xs text-red-700">Terlambat {{ (int) ($borrowing->days_late ?? $borrowing->overdueDays()) }} hari</p>
                                @endif
                                @php
                                    $nominal = max(
                                        (int)($borrowing->fine ?? 0),
                                        (int)($borrowing->calculated_fine ?? 0),
                                        (int)($borrowing->computed_fine ?? 0),
                                        (int)($borrowing->fine_amount ?? 0)
                                    );
                                @endphp
                                <p class="text-sm text-red-600 font-medium">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    Denda: Rp {{ number_format($nominal, 0, ',', '.') }}
                                </p>
                                @php
                                    $paidAmt = (float)($borrowing->paid_amount ?? ($borrowing->fine_paid_amount ?? 0));
                                    $remainAmt = (int)($borrowing->remaining_fine ?? max(0, (int)($borrowing->fine_amount ?? 0) - $paidAmt));
                                @endphp
                                <p class="text-xs text-gray-600">Sudah dibayar: Rp {{ number_format($paidAmt, 0, ',', '.') }}</p>
                                <p class="text-xs {{ $remainAmt > 0 ? 'text-red-700' : 'text-green-700' }}">Sisa: Rp {{ number_format($remainAmt, 0, ',', '.') }}</p>
                                @if($borrowing->notes)
                                    <p class="text-sm text-gray-500 mt-1">
                                        <i class="fas fa-sticky-note mr-1"></i>
                                        {{ $borrowing->notes }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center space-x-2">
                            @if(!$borrowing->fine_paid && $borrowing->fine_amount > 0)
                                @if(auth()->user()->isPerpustakawan())
                                    @php $payFineRoute = route('pustakawan.borrowings.pay-fine', $borrowing); @endphp
                                @elseif(auth()->user()->isGuru())
                                    @php $payFineRoute = route('guru.borrowings.pay-fine', $borrowing); @endphp
                                @else
                                    @php $payFineRoute = null; @endphp
                                @endif
                                @if($payFineRoute)
                                    <form method="POST" action="{{ $payFineRoute }}"
                                          class="inline" onsubmit="return confirm('Bayar denda Rp {{ number_format($borrowing->fine_amount, 0, ',', '.') }}?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="text-blue-600 hover:text-blue-800" title="Bayar Denda">
                                            <i class="fas fa-credit-card"></i>
                                        </button>
                                    </form>
                                @endif
                            @endif

                            @if(auth()->user()->isPerpustakawan())
                                <a href="{{ route('pustakawan.borrowings.show', $borrowing) }}" class="text-blue-600 hover:text-blue-800" title="Detail Peminjaman">
                                    <i class="fas fa-eye"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-12 text-center">
                    <i class="fas fa-receipt text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada denda</h3>
                    <p class="text-gray-500">Semua baik-baik saja, tidak ada denda tercatat.</p>
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    @if(isset($borrowings) && $borrowings->hasPages())
        <div class="mt-6">
            {{ $borrowings->links() }}
        </div>
    @endif
</div>
@endsection
