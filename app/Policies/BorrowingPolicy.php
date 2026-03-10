<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Borrowing;

class BorrowingPolicy
{
    /**
     * Determine if the user can borrow books.
     */
    public function borrow(User $user): bool
    {
        // Check if user is a student
        if ($user->role !== 'student') {
            return false;
        }

        // Check if user has any overdue books
        $hasOverdue = Borrowing::where('user_id', $user->id)
            ->where('status', 'overdue')
            ->exists();

        if ($hasOverdue) {
            return false;
        }

        // Check if user has unpaid fines
        $hasUnpaidFines = $user->fines()->where('paid', false)->exists();

        return !$hasUnpaidFines;
    }

    /**
     * Determine if the user can view their borrowings.
     */
    public function viewOwn(User $user, Borrowing $borrowing): bool
    {
        return $user->id === $borrowing->user_id;
    }
}