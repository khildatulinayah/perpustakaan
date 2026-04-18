<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FineController extends Controller
{
    /**
     * Daftar denda untuk setiap role
     */
    public function index()
    {
        $query = Borrowing::with(['user','book'])
            ->where(function($q){
                $q->where('status','overdue')
                  ->orWhere('fine_amount','>',0);
            })
            ->latest();

        // Hanya pustakawan yang bisa lihat semua
        if (!auth()->user()->isPerpustakawan()) {
            $query->where('user_id', auth()->id());
        }

        // Pencarian nama user atau judul buku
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

        // Filter status pembayaran
        if ($status = request('status')) {
            if ($status === 'paid') {
                $query->where('fine_paid', true);
            } elseif ($status === 'unpaid') {
                $query->where('fine_paid', false);
            }
        }

        // Urutkan agar yang belum dibayar muncul di atas
        $borrowings = $query->orderBy('fine_paid', 'asc')->paginate(10)->withQueryString();

        // 🔹 Hitung ulang denda dan hari keterlambatan (selalu integer dan tidak negatif)
        foreach ($borrowings as $borrowing) {
            $daysLate = 0;

            if ($borrowing->due_date) {
                $due = Carbon::parse($borrowing->due_date);

                if ($borrowing->status !== 'returned') {
                    $daysLate = (int) max(0, $due->diffInDays(Carbon::now(), false));
                } else {
                    if ($borrowing->return_date) {
                        $return = Carbon::parse($borrowing->return_date);
                        $daysLate = (int) max(0, $due->diffInDays($return, false));
                    }
                }
            }

            // Kalau terlambat, hitung denda
            $borrowing->days_late = $daysLate;
            $borrowing->fine_amount = (int) ($borrowing->days_late * 2000);
            $borrowing->paid_amount = (float) ($borrowing->fine_paid_amount ?? 0);
            $borrowing->remaining_fine = (int) max(0, $borrowing->fine_amount - $borrowing->paid_amount);
        }

        $pageItems = $borrowings->getCollection();

        // 🔹 Rekap total (berdasarkan item halaman saat ini)
        $recap = [
            'overdue' => $pageItems->where('days_late', '>', 0)->count(),
            'total_fine' => (int) $pageItems->sum('fine_amount'),
            // Lunas = sisa denda 0 dan total denda > 0
            'paid' => $pageItems->filter(function($it){
                $remain = (int)($it->remaining_fine ?? max(0, (int)($it->fine_amount ?? 0) - (float)($it->fine_paid_amount ?? 0)));
                $fine = (int)($it->fine_amount ?? 0);
                return $fine > 0 && $remain === 0;
            })->count(),
            'unpaid' => $pageItems->filter(function($it){
                $remain = (int)($it->remaining_fine ?? max(0, (int)($it->fine_amount ?? 0) - (float)($it->fine_paid_amount ?? 0)));
                return $remain > 0;
            })->count(),
        ];

        // 🔹 Rekap per pengguna (dari koleksi halaman saat ini)
        $perUser = $pageItems->groupBy('user_id')->map(function ($items) {
            $user = optional($items->first()->user);
            $onlyOverdue = $items->where('days_late', '>', 0);
            $totalFine = (int) $items->sum('fine_amount');
            $totalDays = (int) $items->sum('days_late');
            $paidCount = $items->filter(function($it){
                $remain = (int)($it->remaining_fine ?? max(0, (int)($it->fine_amount ?? 0) - (float)($it->fine_paid_amount ?? 0)));
                $fine = (int)($it->fine_amount ?? 0);
                return $fine > 0 && $remain === 0;
            })->count();
            $unpaidCount = $items->filter(function($it){
                $remain = (int)($it->remaining_fine ?? max(0, (int)($it->fine_amount ?? 0) - (float)($it->fine_paid_amount ?? 0)));
                return $remain > 0;
            })->count();
            $unpaidAmount = (int) $items->sum(function($it){
                $paid = (float)($it->fine_paid_amount ?? 0);
                return max(0, (int)($it->fine_amount ?? 0) - $paid);
            });

            return [
                'user_id' => $user->id ?? null,
                'name' => $user->name ?? '—',
                'role' => $user->role ?? '—',
                'overdue_count' => $onlyOverdue->count(),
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
     * Bayar denda sebagian
     */
    public function payPartial(Request $request, $id)
    {
        $request->validate([
            'amount' => ['required','numeric','min:1']
        ]);

        $borrowing = Borrowing::findOrFail($id);

        // Hitung denda berjalan
        $daysLate = 0;
        if ($borrowing->due_date) {
            $due = Carbon::parse($borrowing->due_date);
            if ($borrowing->status !== 'returned') {
                $daysLate = (int) max(0, $due->diffInDays(Carbon::now(), false));
            } elseif ($borrowing->return_date) {
                $ret = Carbon::parse($borrowing->return_date);
                $daysLate = (int) max(0, $due->diffInDays($ret, false));
            }
        }
        $fineNow = (int) ($daysLate * 2000);
        $paid = (float) ($borrowing->fine_paid_amount ?? 0);
        $remain = max(0, $fineNow - $paid);
        if ($remain <= 0) {
            return back()->with('info','Tidak ada sisa denda yang perlu dibayar.');
        }

        $pay = min((float)$request->input('amount'), $remain);
        $borrowing->fine_paid_amount = $paid + $pay;
        $borrowing->fine_paid = ($borrowing->fine_paid_amount >= $fineNow);
        $borrowing->save();

        return back()->with('success', 'Pembayaran sebagian berhasil dicatat.');
    }

    public function pay($id)
    {
        $borrowing = Borrowing::findOrFail($id);
        if ($borrowing->user_id !== Auth::id() && !Auth::user()->isPerpustakawan()) abort(403);
        $borrowing->fine_paid = true;
        $borrowing->fine_paid_amount = $borrowing->fine_amount;
        $borrowing->save();
        return back()->with('success', 'Denda telah ditandai sebagai lunas.');
    }

    public function unpay($id)
    {
        if (!Auth::user()->isPerpustakawan()) abort(403);
        $borrowing = Borrowing::findOrFail($id);
        $borrowing->fine_paid = false;
        $borrowing->save();
        return back()->with('success', 'Status pembayaran denda diubah menjadi belum dibayar.');
    }

    public function recalcAll()
    {
        if (!Auth::user()->isPerpustakawan()) abort(403);
        $items = Borrowing::whereNotNull('due_date')
            ->where('due_date','<', now())
            ->where('status','!=','returned')
            ->get();

        foreach ($items as $item) {
            $due = Carbon::parse($item->due_date);
            $daysLate = $due->diffInDays(Carbon::now(), false);
            $item->fine_amount = $daysLate > 0 ? $daysLate * 2000 : 0;
            $item->save();
        }

        return back()->with('success', 'Semua denda telah diperbarui.');
    }
}
