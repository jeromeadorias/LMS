<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function borrowedBooks(Request $request)
    {
        $query = Borrowing::with(['user', 'book'])
            ->where('status', 'borrowed');

        if ($request->has('date_from')) {
            $query->whereDate('borrow_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->whereDate('borrow_date', '<=', $request->date_to);
        }

        $borrowings = $query->get();
        $totalBorrowed = $borrowings->count();

        return view('reports.borrowed', compact('borrowings', 'totalBorrowed'));
    }

    public function overdueList()
    {
        $overdueBooks = Borrowing::with(['user', 'book'])
            ->where('status', 'overdue')
            ->orWhere(function($query) {
                $query->where('status', 'borrowed')
                      ->where('due_date', '<', Carbon::now());
            })
            ->get();

        foreach ($overdueBooks as $borrowing) {
            $borrowing->days_overdue = Carbon::now()->diffInDays($borrowing->due_date);
            $borrowing->fine = $borrowing->days_overdue * 1.00;
        }

        $totalFines = $overdueBooks->sum('fine');

        return view('reports.overdue', compact('overdueBooks', 'totalFines'));
    }

    public function popularBooks()
    {
        $popularBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->limit(10)
            ->get();

        return view('reports.popular', compact('popularBooks'));
    }

    public function userHistory(User $user)
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalFines = $borrowings->sum('fine_amount');
        $totalBorrowed = $borrowings->count();

        return view('reports.user-history', compact('user', 'borrowings', 'totalFines', 'totalBorrowed'));
    }

    public function sendReminders()
    {
        $overdueBorrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'overdue')
            ->orWhere(function ($query) {
                $query->where('status', 'borrowed')
                      ->where('due_date', '<', Carbon::now());
            })
            ->get();

        // Example: loop for sending reminders
        foreach ($overdueBorrowings as $borrowing) {

            // Here you could send email notification
            // Mail::to($borrowing->user->email)->send(new OverdueReminder($borrowing));

            // Optional: update status automatically
            if ($borrowing->status == 'borrowed' && $borrowing->due_date < Carbon::now()) {
                $borrowing->status = 'overdue';
                $borrowing->save();
            }
        }

        return redirect()->back()->with(
            'success',
            'Reminders sent to ' . $overdueBorrowings->count() . ' students.'
        );
    }
}