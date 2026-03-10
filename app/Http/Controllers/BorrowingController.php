<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Fine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class BorrowingController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display all borrowings (Librarian only)
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Borrowing::class); // Use policy for librarian access

        $query = Borrowing::with(['user', 'book']);

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by user name, student ID, book title, or author
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%")
                ->orWhere('student_id', 'like', "%{$search}%"))
                ->orWhereHas('book', fn($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%"));
        }

        $borrowings = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $totalBorrowed = Borrowing::where('status', 'borrowed')->count();
        $totalOverdue = Borrowing::where('status', 'overdue')->count();
        $totalReturned = Borrowing::where('status', 'returned')->count();
        $totalFines = Fine::where('paid', false)->sum('amount');

        return view('librarian.borrowings', compact('borrowings', 'totalBorrowed', 'totalOverdue', 'totalReturned', 'totalFines'));
    }

    /**
     * Display student's own borrowings
     */
    public function myBorrowings()
    {
        $user = Auth::user();
        $this->authorize('view', $user); // Ensure students cannot view others

        // Current borrowings
        $currentBorrowings = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->orderBy('due_date', 'asc')
            ->get();

        // Borrowing history (returned)
        $history = Borrowing::with('book')
            ->where('user_id', $user->id)
            ->where('status', 'returned')
            ->orderBy('return_date', 'desc')
            ->paginate(10);

        $totalFines = Fine::where('user_id', $user->id)
            ->where('paid', false)
            ->sum('amount');

        $overdueCount = $currentBorrowings->where('status', 'overdue')->count();

        return view('student.borrowings', compact('currentBorrowings', 'history', 'totalFines', 'overdueCount'));
    }

    /**
     * Store a newly created borrowing (Student only)
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $this->authorize('borrow', Borrowing::class); // Ensure only students can borrow

        $request->validate([
            'book_id' => 'required|exists:books,id',
        ]);

        $book = Book::findOrFail($request->book_id);

        // Availability check
        if (!$book->isAvailable()) {
            return redirect()->back()->with('error', 'This book is not available.');
        }

        // Already borrowed
        if (Borrowing::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->exists()) {
            return redirect()->back()->with('error', 'You already borrowed this book.');
        }

        // Max borrowed books
        if (Borrowing::where('user_id', $user->id)
            ->whereIn('status', ['borrowed', 'overdue'])
            ->count() >= 5) {
            return redirect()->back()->with('error', 'Maximum 5 books allowed at a time.');
        }

        // Max overdue books
        if (Borrowing::where('user_id', $user->id)
            ->where('status', 'overdue')
            ->count() >= 3) {
            return redirect()->back()->with('error', 'You have too many overdue books.');
        }

        // Max unpaid fines
        if (Fine::where('user_id', $user->id)->where('paid', false)->sum('amount') > 10) {
            return redirect()->back()->with('error', 'Unpaid fines exceed $10.');
        }

        $borrowing = Borrowing::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'borrow_date' => Carbon::now(),
            'due_date' => Carbon::now()->addDays(14),
            'status' => 'borrowed'
        ]);

        $book->decrementQuantity();

        return redirect()->route('student.borrowings')
            ->with('success', 'Book borrowed successfully! Due: ' . $borrowing->due_date->format('M d, Y'));
    }

    /**
     * Return a borrowed book (Librarian only)
     */
    public function returnBook(Borrowing $borrowing)
    {
        $this->authorize('return', $borrowing);

        $returnDate = Carbon::now();
        $fineAmount = 0;

        if ($returnDate->gt($borrowing->due_date)) {
            $daysOverdue = $returnDate->diffInDays($borrowing->due_date);
            $fineAmount = $daysOverdue * 1;

            Fine::create([
                'borrowing_id' => $borrowing->id,
                'user_id' => $borrowing->user_id,
                'amount' => $fineAmount,
                'paid' => false
            ]);
        }

        $borrowing->update([
            'return_date' => $returnDate,
            'fine_amount' => $fineAmount,
            'status' => 'returned'
        ]);

        $borrowing->book->incrementQuantity();

        $message = 'Book returned successfully.';
        if ($fineAmount > 0) $message .= ' Fine: $' . number_format($fineAmount, 2);

        return redirect()->route('librarian.borrowings.index')->with('success', $message);
    }

    /**
     * Check and mark overdue borrowings (Librarian only)
     */
    public function checkOverdue()
    {
        $this->authorize('updateOverdue', Borrowing::class);

        $overdueBorrowings = Borrowing::where('status', 'borrowed')
            ->where('due_date', '<', Carbon::now())
            ->get();

        foreach ($overdueBorrowings as $borrowing) {
            $borrowing->update(['status' => 'overdue']);

            $daysOverdue = Carbon::now()->diffInDays($borrowing->due_date);
            $fineAmount = $daysOverdue * 1;

            Fine::updateOrCreate(
                ['borrowing_id' => $borrowing->id],
                [
                    'user_id' => $borrowing->user_id,
                    'amount' => $fineAmount,
                    'paid' => false
                ]
            );
        }

        return redirect()->back()->with('success', $overdueBorrowings->count() . ' overdue books updated.');
    }
}