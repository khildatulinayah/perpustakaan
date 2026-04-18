<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'due_date',
        'status',
        'notes',
        'fine_amount',
        'fine_paid',
        'fine_calculated_at',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'due_date' => 'date',
        'fine_amount' => 'decimal:2',
        'fine_paid' => 'boolean',
        'fine_calculated_at' => 'datetime',
    ];

    /**
     * Get the user that owns the borrowing.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book that was borrowed.
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Check if borrowing is overdue
     */
    public function isOverdue()
    {
        return $this->status === 'borrowed' && $this->due_date < now();
    }

    /**
     * Calculate fine amount based on overdue days
     */
    public function calculateFine()
    {
        // Berlaku denda Rp2000 per hari mulai hari pertama melewati jatuh tempo
        if (!$this->due_date) {
            return 0;
        }
        $refStatus = $this->status;
        $isPastDue = $this->due_date->lt(now());
        if (! $isPastDue) {
            return 0;
        }
        $overdueDays = now()->diffInDays($this->due_date);
        return max($overdueDays, 0) * 2000;
    }

    /**
     * Update fine amount and mark as calculated
     */
    public function updateFine()
    {
        // Jika melewati jatuh tempo, set status overdue dan hitung denda per hari
        if ($this->due_date && $this->due_date < now()) {
            $fineAmount = $this->calculateFine();
            $data = [
                'fine_amount' => $fineAmount,
                'fine_calculated_at' => now(),
            ];
            if ($this->status !== 'returned') {
                $data['status'] = 'overdue';
            }
            $this->update($data);
            return $fineAmount;
        }
        return 0;
    }

    /**
     * Jumlah hari terlambat (0 jika tidak terlambat)
     */
    public function overdueDays(): int
    {
        if ($this->due_date && $this->due_date < now()) {
            return now()->diffInDays($this->due_date);
        }
        return 0;
    }

    /**
     * Aksesori: denda terhitung saat ini (tanpa melihat nilai tersimpan)
     */
    public function getComputedFineAttribute(): int
    {
        return (int) $this->calculateFine();
    }

    /**
     * Mark fine as paid
     */
    public function markFineAsPaid()
    {
        $this->update([
            'fine_paid' => true
        ]);
    }
}
