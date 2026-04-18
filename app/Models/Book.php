<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'description',
        'stock',
        'category',
        'publication_year',
        'publisher',
        'cover',
    ];

    /**
     * Get the borrowings for the book.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Get available stock
     */
    public function getAvailableStockAttribute()
    {
        // 'stock' in this app already represents the current available copies
        // (we decrement on borrow and increment on return in controllers).
        // So available_stock should just mirror non-negative stock.
        return max((int) $this->stock, 0);
    }
}
