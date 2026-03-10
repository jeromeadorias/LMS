<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'book_id', 'borrow_date', 'due_date', 'return_date', 'fine_amount', 'status'
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function fine()
    {
        return $this->hasOne(Fine::class);
    }

    public function calculateFine()
    {
        if ($this->return_date && $this->return_date > $this->due_date) {
            $daysOverdue = $this->return_date->diffInDays($this->due_date);
            return $daysOverdue * 1.00; // $1 per day fine
        }
        return 0;
    }
}