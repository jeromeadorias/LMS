@extends('layouts.app')

@section('title', 'My Borrowings')
@section('page-title', 'My Borrowed Books')

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Currently Reading</h6>
                        <h3 class="text-white">{{ $currentBorrowings->count() }}</h3>
                    </div>
                    <i class="fas fa-book-reader fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-{{ $overdueCount > 0 ? 'danger' : 'success' }} text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Overdue Books</h6>
                        <h3 class="text-white">{{ $overdueCount }}</h3>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50">Pending Fines</h6>
                        <h3 class="text-white">${{ number_format($totalFines, 2) }}</h3>
                    </div>
                    <i class="fas fa-dollar-sign fa-3x text-white-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Current Borrowings -->
<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Currently Borrowed Books</h5>
        <a href="{{ route('books.index') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus me-1"></i>Borrow More
        </a>
    </div>
    <div class="card-body">
        @if($currentBorrowings->count() > 0)
            <div class="row">
                @foreach($currentBorrowings as $borrowing)
                    <div class="col-md-6 mb-3">
                        <div class="card border-{{ $borrowing->status === 'overdue' ? 'danger' : 'warning' }} h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">{{ $borrowing->book->title }}</h6>
                                        <p class="card-text small text-muted mb-1">
                                            <i class="fas fa-user me-1"></i>{{ $borrowing->book->author }}
                                        </p>
                                        <p class="card-text small mb-2">
                                            <i class="fas fa-barcode me-1"></i>
                                            ISBN: {{ $borrowing->book->isbn }}
                                        </p>
                                        
                                        @php
                                            $today = \Carbon\Carbon::now();
                                            $dueDate = $borrowing->due_date;
                                            $daysLeft = $today->diffInDays($dueDate, false);
                                        @endphp
                                        
                                        <div class="mt-2">
                                            @if($daysLeft < 0)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-exclamation-circle me-1"></i>
                                                    {{ abs($daysLeft) }} days overdue
                                                </span>
                                            @elseif($daysLeft == 0)
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Due today
                                                </span>
                                            @elseif($daysLeft <= 3)
                                                <span class="badge bg-warning">
                                                    <i class="fas fa-clock me-1"></i>
                                                    {{ $daysLeft }} days left
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i>
                                                    {{ $daysLeft }} days left
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="text-end">
                                        <span class="badge bg-{{ $borrowing->status === 'overdue' ? 'danger' : 'warning' }} mb-2">
                                            {{ ucfirst($borrowing->status) }}
                                        </span>
                                        <br>
                                        <small class="text-muted">Borrowed:</small>
                                        <br>
                                        <small>{{ $borrowing->borrow_date->format('M d, Y') }}</small>
                                        <br>
                                        <small class="text-muted">Due:</small>
                                        <br>
                                        <strong>{{ $borrowing->due_date->format('M d, Y') }}</strong>
                                    </div>
                                </div>
                                
                                @if($borrowing->status === 'overdue')
                                    <div class="alert alert-danger mt-2 mb-0 py-1 px-2 small">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Please return this book immediately to avoid additional fines.
                                        @if($borrowing->fine_amount > 0)
                                            <br>Current fine: <strong>${{ number_format($borrowing->fine_amount, 2) }}</strong>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
                <h6 class="text-muted">You haven't borrowed any books yet</h6>
                <p class="text-muted small mb-3">Browse our collection and start reading today!</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">
                    <i class="fas fa-search me-2"></i>Browse Books
                </a>
            </div>
        @endif
    </div>
</div>

<!-- Borrowing History -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Borrowing History</h5>
    </div>
    <div class="card-body">
        @if($history->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Borrow Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Fine Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($history as $borrowing)
                            <tr>
                                <td>{{ $borrowing->book->title }}</td>
                                <td>{{ $borrowing->book->author }}</td>
                                <td>{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                                <td>{{ $borrowing->return_date ? $borrowing->return_date->format('M d, Y') : '-' }}</td>
                                <td>
                                    <span class="badge bg-success">Returned</span>
                                </td>
                                <td>
                                    @if($borrowing->fine_amount > 0)
                                        @if($borrowing->fine && $borrowing->fine->paid)
                                            <span class="text-success">${{ number_format($borrowing->fine_amount, 2) }}</span>
                                            <br><small class="text-success">(Paid)</small>
                                        @else
                                            <span class="text-danger">${{ number_format($borrowing->fine_amount, 2) }}</span>
                                            <br><small class="text-danger">(Unpaid)</small>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $history->links() }}
            </div>
        @else
            <p class="text-muted text-center mb-0">No borrowing history yet.</p>
        @endif
    </div>
</div>
@endsection