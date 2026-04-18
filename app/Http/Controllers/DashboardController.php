<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function perpustakawan()
    {
        // Update fines for overdue borrowings
        $this->updateOverdueFines();

        $stats = [
            'total_books' => Book::count(),
            'total_users' => User::count(),
            'total_borrowings' => Borrowing::count(),
            'active_borrowings' => Borrowing::where('status', 'borrowed')->count(),
            'overdue_borrowings' => Borrowing::where('status', 'overdue')->count(),
            'total_fines' => Borrowing::sum('fine_amount'),
            'unpaid_fines' => Borrowing::where('fine_paid', false)->sum('fine_amount'),
        ];

        $recent_borrowings = Borrowing::with(['user', 'book'])
            ->latest()
            ->limit(5)
            ->get();

        $recent_books = Book::latest()->limit(5)->get();

        return view('dashboard.perpustakawan', compact('stats', 'recent_borrowings', 'recent_books'));
    }

    public function guru()
    {
        $user = auth()->user();

        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('stock', '>', 0)->count(),
            'my_borrowings' => Borrowing::where('user_id', $user->id)->count(),
            'active_borrowings' => Borrowing::where('user_id', $user->id)
                ->where('status', 'borrowed')
                ->count(),
        ];

        $my_borrowings = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $recent_books = Book::where('stock', '>', 0)
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.guru', compact('stats', 'my_borrowings', 'recent_books'));
    }

    public function siswa()
    {
        $user = auth()->user();

        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('stock', '>', 0)->count(),
            'my_borrowings' => Borrowing::where('user_id', $user->id)->count(),
            'active_borrowings' => Borrowing::where('user_id', $user->id)
                ->where('status', 'borrowed')
                ->count(),
        ];

        $my_borrowings = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $recent_books = Book::where('stock', '>', 0)
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.siswa', compact('stats', 'my_borrowings', 'recent_books'));
    }

    /**
     * Update fines for overdue borrowings
     * (sinkron dengan FineController)
     */
    private function updateOverdueFines()
    {
        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', now())
            ->get();

        foreach ($overdueBorrowings as $borrowing) {
            $due = Carbon::parse($borrowing->due_date);
            $daysLate = $due->diffInDays(Carbon::now(), false);

            // Kalau lewat tenggat, tandai sebagai overdue
            if ($daysLate > 0) {
                $borrowing->status = 'overdue';
                $borrowing->fine_amount = $daysLate * 2000;
                $borrowing->save();
            }
        }
    }
}
