@extends('layouts.app')

@section('title', 'My Reading History')
@section('page-title', 'My Reading History')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Books Borrowed</h6>
                <h3 class="text-white">{{ $totalBorrowed }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="text-white-50">Currently Reading</h6>
                <h3 class="text-white">{{ $borrowings->where('status', 'borrowed')->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Fines</h6>
                <h3 class="text-white">${{ number_format($totalFines, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Borrowing History</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Fine</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->book->author }}</td>
                            <td>{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td>
                                @if($borrowing->return_date)
                                    {{ $borrowing->return_date->format('M d, Y') }}
                                @else
                                    <span class="text-warning">Not returned</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'borrowed' => 'warning',
                                        'overdue' => 'danger',
                                        'returned' => 'success'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$borrowing->status] ?? 'secondary' }}">
                                    {{ ucfirst($borrowing->status) }}
                                </span>
                            </td>
                            <td>
                                @if($borrowing->fine_amount > 0)
                                    <span class="text-danger">${{ number_format($borrowing->fine_amount, 2) }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No borrowing history found.</p>
                                <a href="{{ route('books.index') }}" class="btn btn-primary">
                                    Browse Books
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection