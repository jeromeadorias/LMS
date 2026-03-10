@extends('layouts.app')

@section('title', 'Borrowed Books Report')
@section('page-title', 'Currently Borrowed Books')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('reports.borrowed') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">From Date</label>
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">To Date</label>
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary d-block">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Borrowed</h6>
                <h3 class="text-white">{{ $borrowings->count() }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Borrower</th>
                        <th>Student ID</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Days Borrowed</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                        <tr>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->book->author }}</td>
                            <td>{{ $borrowing->user->name }}</td>
                            <td>{{ $borrowing->user->student_id ?? 'N/A' }}</td>
                            <td>{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td>
                                @php
                                    $daysBorrowed = now()->diffInDays($borrowing->borrow_date);
                                @endphp
                                {{ $daysBorrowed }} days
                            </td>
                            <td>
                                @if(now() > $borrowing->due_date)
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-success">On Time</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <p class="text-muted mb-0">No borrowed books found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <button class="btn btn-success" onclick="window.print()">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
            <a href="{{ route('reports.borrowed', array_merge(request()->all(), ['export' => 'pdf'])) }}" 
               class="btn btn-danger">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </a>
        </div>
    </div>
</div>
@endsection