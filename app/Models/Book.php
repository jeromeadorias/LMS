<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 
        'author', 
        'isbn', 
        'quantity', 
        'available_quantity', 
        'description', 
        'status'
    ];

    /**
     * Relationship: A book can have many borrowings
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Check if the book is available for borrowing
     */
    public function isAvailable()
    {
        return $this->available_quantity > 0 && $this->status === 'available';
    }

    /**
     * Decrement available quantity by 1
     */
    public function decrementQuantity()
    {
        $this->decrement('available_quantity');
    }

    /**
     * Increment available quantity by 1
     */
    public function incrementQuantity()
    {
        $this->increment('available_quantity');
    }
}