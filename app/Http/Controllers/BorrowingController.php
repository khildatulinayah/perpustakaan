<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BorrowingController extends Controller
{
    /**
     * Menampilkan semua data peminjaman
     */
    public function index()
    {
        $base = Borrowing::with(['user', 'book'])->latest();

        // Jika bukan perpustakawan, hanya tampilkan peminjaman milik user sendiri
        if (!auth()->user()->isPerpustakawan()) {
            $base->where('user_id', auth()->id());
        }

        if (request('search')) {
            $search = request('search');
            $base->where(function($w) use ($search) {
                $w->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Recap counts (ignore status filter)
        $forCount = (clone $base);
        $recap = [
            'pending' => (clone $forCount)->where('status','pending')->count(),
            'approved' => (clone $forCount)->where('status','approved')->count(),
            'borrowed' => (clone $forCount)->where('status','borrowed')->count(),
            'returned' => (clone $forCount)->where('status','returned')->count(),
            'overdue' => (clone $forCount)->where('status','overdue')->count(),
            'all' => (clone $forCount)->count(),
        ];

        // Apply optional status filter for list
        $query = (clone $base);
        if (request('status')) {
            $query->where('status', request('status'));
        }

        $borrowings = $query->paginate(10)->withQueryString();

        // Auto update denda dan status overdue untuk item yang terlihat
        foreach ($borrowings as $item) {
            if ($item->due_date && $item->due_date < now() && $item->status !== 'returned') {
                $item->updateFine();
            }
        }

        return view('borrowings.index', compact('borrowings','recap'));
    }

    /**
     * Tampilkan detail peminjaman
     */
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'book']);
        if ($borrowing->status === 'borrowed' && $borrowing->due_date < now()) {
            $borrowing->updateFine();
            $borrowing->refresh();
        }
        return view('borrowings.show', compact('borrowing'));
    }

    /**
     * Form tambah peminjaman baru
     */
    public function create()
    {
        $userQuery = User::query();
        if ($search = request('user_search')) {
            $userQuery->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nis', 'like', "%{$search}%")
                  ->orWhere('teacher_code', 'like', "%{$search}%");
            });
        }
        $users = $userQuery->whereIn('role', ['siswa','guru'])->orderBy('name')->limit(50)->get();
        $bookQuery = Book::query();
        if ($bsearch = request('search')) {
            $bookQuery->where(function($q) use ($bsearch) {
                $q->where('title', 'like', "%{$bsearch}%")
                  ->orWhere('author', 'like', "%{$bsearch}%")
                  ->orWhere('publisher', 'like', "%{$bsearch}%")
                  ->orWhere('isbn', 'like', "%{$bsearch}%");
            });
        }
        $books = $bookQuery->where('stock', '>', 0)->orderBy('title')->limit(50)->get();
        return view('borrowings.create', compact('users', 'books'));
    }

    /**
     * Simpan peminjaman baru (admin langsung catat peminjaman aktif)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'nullable|date',
            'due_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $book = Book::findOrFail($validated['book_id']);
        if ($book->stock <= 0) {
            return back()->withErrors(['book_id' => 'Stok buku tidak tersedia'])->withInput();
        }

        $borrowing = new Borrowing();
        $borrowing->user_id = $validated['user_id'];
        $borrowing->book_id = $validated['book_id'];
        $borrowDate = isset($validated['borrow_date']) ? Carbon::parse($validated['borrow_date']) : Carbon::now();
        $borrowing->borrow_date = $borrowDate;
        $dueDate = isset($validated['due_date']) ? Carbon::parse($validated['due_date']) : $borrowDate->copy()->addDays(7);
        if ($dueDate->lt($borrowDate)) {
            return back()->withErrors(['due_date' => 'Tanggal pengembalian harus setelah atau sama dengan tanggal pinjam'])->withInput();
        }
        $borrowing->due_date = $dueDate;
        $borrowing->notes = $validated['notes'] ?? null;
        $borrowing->status = 'borrowed';
        $borrowing->save();

        // Kurangi stok buku saat dipinjam
        $book->decrement('stock');

        return redirect()->route('pustakawan.borrowings.index')->with('success', 'Peminjaman berhasil dibuat.');
    }

    /**
     * Form edit peminjaman
     */
    public function edit($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        $users = User::where('role', 'siswa')->get();
        $books = Book::all();
        return view('borrowings.edit', compact('borrowing', 'users', 'books'));
    }

    /**
     * Update data peminjaman
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:borrowed,returned,overdue',
            'return_date' => 'nullable|date',
        ]);

        $borrowing = Borrowing::findOrFail($id);
        $previousStatus = $borrowing->status;
        $borrowing->status = $validated['status'];

        if ($validated['status'] === 'returned' && $previousStatus !== 'returned') {
            $borrowing->return_date = $validated['return_date'] ? Carbon::parse($validated['return_date']) : Carbon::now();
            $book = Book::findOrFail($borrowing->book_id);
            $book->increment('stock');
        }

        $borrowing->save();

        return redirect()->route('pustakawan.borrowings.index')->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    /**
     * Tandai sebagai dikembalikan otomatis
     */
    public function returnBook($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status === 'returned') {
            return redirect()->back()->with('info', 'Buku ini sudah dikembalikan.');
        }

        $borrowing->status = 'returned';
        $borrowing->return_date = Carbon::now();
        $borrowing->save();

        // Tambahkan stok buku
        $book = Book::findOrFail($borrowing->book_id);
        $book->increment('stock');

        return redirect()->back()->with('success', 'Buku berhasil dikembalikan.');
    }

    /**
     * Hapus peminjaman
     */
    public function destroy($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        // Jika masih dipinjam, stok buku dikembalikan
        if ($borrowing->status === 'borrowed') {
            $book = Book::findOrFail($borrowing->book_id);
            $book->increment('stock');
        }

        $borrowing->delete();
        return redirect()->route('pustakawan.borrowings.index')->with('success', 'Data peminjaman berhasil dihapus.');
    }

    /**
     * Approve pending borrowing (admin) -> set borrowed and decrement stock
     */
    public function approve($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        if ($borrowing->status !== 'pending') {
            return back()->with('info', 'Peminjaman tidak dalam status pending.');
        }

        // Tandai sebagai disetujui; pengurangan stok dilakukan saat peminjaman dimulai
        $borrowing->status = 'approved';
        $borrowing->save();

        return back()->with('success', 'Peminjaman telah disetujui.');
    }

    /**
     * Tolak permintaan peminjaman (admin)
     */
    public function reject($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        if ($borrowing->status !== 'pending') {
            return back()->with('info', 'Peminjaman tidak dalam status pending.');
        }

        $borrowing->status = 'rejected';
        $borrowing->save();

        return back()->with('success', 'Peminjaman telah ditolak.');
    }

    /**
     * Siswa/Guru mengajukan permintaan peminjaman -> status pending
     */
    public function requestBorrow(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'due_date' => 'nullable|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $borrowing = new Borrowing();
        $borrowing->user_id = Auth::id();
        $borrowing->book_id = $validated['book_id'];
        $borrowing->due_date = isset($validated['due_date']) ? Carbon::parse($validated['due_date']) : Carbon::now()->addDays(7);
        $borrowing->notes = $validated['notes'] ?? null;
        $borrowing->status = 'pending';
        $borrowing->save();

        return back()->with('success', 'Permintaan peminjaman telah diajukan dan menunggu persetujuan.');
    }

    /**
     * Siswa/Guru mengajukan pengembalian atau langsung proses pengembalian
     */
    public function requestReturn($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->user_id !== Auth::id() && !Auth::user()->isPerpustakawan()) {
            abort(403);
        }

        if ($borrowing->status !== 'borrowed') {
            return back()->with('info', 'Peminjaman tidak dalam status dipinjam.');
        }

        // Proses pengembalian langsung
        $borrowing->status = 'returned';
        $borrowing->return_date = Carbon::now();
        $borrowing->save();

        $book = Book::findOrFail($borrowing->book_id);
        $book->increment('stock');

        return back()->with('success', 'Pengembalian buku berhasil diproses.');
    }

    /**
     * Tandai denda sebagai sudah dibayar
     */
    public function payFine($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->user_id !== Auth::id() && !Auth::user()->isPerpustakawan()) {
            abort(403);
        }

        $borrowing->fine_paid = true;
        $borrowing->save();

        return back()->with('success', 'Denda telah ditandai sebagai lunas.');
    }

    /**
     * Mulai peminjaman dari status approved -> borrowed (admin)
     */
    public function startBorrow($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status !== 'approved') {
            return back()->with('info', 'Peminjaman tidak dalam status disetujui.');
        }

        $book = Book::findOrFail($borrowing->book_id);
        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku tidak mencukupi untuk memulai peminjaman.');
        }

        $borrowing->status = 'borrowed';
        $borrowing->borrow_date = $borrowing->borrow_date ?: Carbon::now();
        $borrowing->save();

        $book->decrement('stock');

        return back()->with('success', 'Peminjaman dimulai dan stok berkurang.');
    }

    /**
     * Daftar denda untuk setiap role
     */
    public function fines()
    {
        $query = Borrowing::with(['user','book'])
            ->where(function($q){
                $q->where('status','overdue')
                  ->orWhere('fine_amount','>',0);
            })
            ->latest();

        // Filter role: non-admin hanya lihat miliknya
        if (!auth()->user()->isPerpustakawan()) {
            $query->where('user_id', auth()->id());
        }

        // Search by user or book
        if ($search = request('search')) {
            $query->where(function($w) use ($search) {
                $w->whereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('book', function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%");
                });
            });
        }

        // Status: paid/unpaid (hanya bermakna untuk yang memiliki fine_amount > 0)
        if ($status = request('status')) {
            if ($status === 'paid') {
                $query->where('fine_paid', true);
            } elseif ($status === 'unpaid') {
                $query->where('fine_paid', false);
            }
        }

        // Pre-calc: update all matching overdue items in current scope (could be limited set)
        $allItems = (clone $query)->get();
        foreach ($allItems as $item) {
            if ($item->due_date && $item->due_date < now() && $item->status !== 'returned') {
                $item->updateFine();
            }
        }

        // Fetch fresh after updates
        $borrowings = $query->paginate(10)->withQueryString();

        // Recompute recap using computed fines so UI shows angka benar meski DB belum tersimpan
        $allFresh = (clone $query)->with('user')->get();
        $computedTotals = [
            'total_fine' => 0,
            'paid' => 0,
            'unpaid' => 0,
        ];
        foreach ($allFresh as $row) {
            $currFine = $row->due_date && $row->due_date < now() && $row->status !== 'returned' ? $row->calculateFine() : (float) $row->fine_amount;
            $computedTotals['total_fine'] += $currFine;
            if ($currFine > 0) {
                if ($row->fine_paid) $computedTotals['paid'] += 1; else $computedTotals['unpaid'] += 1;
            }
        }

        $forCount = (clone $query);
        $recap = [
            'overdue' => (clone $forCount)->where('status','overdue')->count(),
            'total_fine' => $computedTotals['total_fine'],
            'paid' => $computedTotals['paid'],
            'unpaid' => $computedTotals['unpaid'],
        ];

        // Per-user aggregation using computed fines and overdue days
        $perUser = $allFresh->groupBy('user_id')->map(function($items){
            $user = optional($items->first()->user);
            $overdueCount = $items->where('status','overdue')->count();
            $totalDays = 0; $totalFine = 0; $paidCount = 0; $unpaidCount = 0; $unpaidAmount = 0;
            foreach ($items as $it) {
                $days = ($it->due_date && $it->due_date < now()) ? now()->diffInDays($it->due_date) : 0;
                $totalDays += $days;
                $fine = ($days > 0 && $it->status !== 'returned') ? $days * 2000 : (float) $it->fine_amount;
                $totalFine += $fine;
                if ($fine > 0) {
                    if ($it->fine_paid) $paidCount++; else { $unpaidCount++; $unpaidAmount += $fine; }
                }
            }
            return [
                'user_id' => $user->id ?? null,
                'name' => $user->name ?? '—',
                'role' => $user->role ?? '—',
                'overdue_count' => $overdueCount,
                'overdue_days' => $totalDays,
                'total_fine' => $totalFine,
                'paid_count' => $paidCount,
                'unpaid_count' => $unpaidCount,
                'unpaid_amount' => $unpaidAmount,
            ];
        })->values();

        return view('fines.index', compact('borrowings','recap','perUser'));
    }

    /**
     * Admin: Tandai denda belum dibayar
     */
    public function unpayFine($id)
    {
        if (!Auth::user()->isPerpustakawan()) abort(403);
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->fine_paid = false;
        $borrowing->save();
        return back()->with('success', 'Status pembayaran denda diubah menjadi belum dibayar.');
    }

    /**
     * Admin: Rehitung denda per hari berjalan
     */
    public function recalcFine($id)
    {
        if (!Auth::user()->isPerpustakawan()) abort(403);
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->updateFine();
        return back()->with('success', 'Denda telah diperbarui.');
    }

    /**
     * Admin: Rehitung semua denda untuk item overdue dalam scope admin
     */
    public function recalcAllFines()
    {
        if (!Auth::user()->isPerpustakawan()) abort(403);
        $items = Borrowing::whereNotNull('due_date')->where('due_date','<', now())->where('status','!=','returned')->get();
        foreach ($items as $item) {
            $item->updateFine();
        }
        return back()->with('success', 'Semua denda telah diperbarui.');
    }
}
