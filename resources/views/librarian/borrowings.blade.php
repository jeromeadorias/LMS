@extends('layouts.app')

@section('title', 'Borrowing Management')
@section('page-title', 'Borrowing Management')

@section('page-actions')
    <button type="button" class="btn btn-warning" onclick="checkOverdue()">
        <i class="fas fa-exclamation-triangle me-2"></i>Check Overdue
    </button>
@endsection

@section('content')
<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Borrowed</h6>
                <h3 class="text-white">{{ $totalBorrowed }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="text-white-50">Overdue</h6>
                <h3 class="text-white">{{ $totalOverdue }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h6 class="text-white-50">Returned</h6>
                <h3 class="text-white">{{ $totalReturned }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="text-white-50">Unpaid Fines</h6>
                <h3 class="text-white">${{ number_format($totalFines, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('librarian.borrowings.index') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text" 
                           class="form-control" 
                           name="search" 
                           placeholder="Search by student name, book title..."
                           value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="all">All Status</option>
                    <option value="borrowed" {{ request('status') == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>Overdue</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
            <div class="col-md-2">
                <a href="{{ route('librarian.borrowings.index') }}" class="btn btn-secondary w-100">
                    <i class="fas fa-redo me-2"></i>Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Borrowings Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
                        <th>Student ID</th>
                        <th>Borrow Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                        <th>Fine</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($borrowings as $borrowing)
                        <tr>
                            <td>
                                <strong>{{ $borrowing->book->title }}</strong><br>
                                <small class="text-muted">{{ $borrowing->book->author }}</small>
                            </td>
                            <td>{{ $borrowing->user->name }}</td>
                            <td>{{ $borrowing->user->student_id ?? 'N/A' }}</td>
                            <td>{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td class="{{ $borrowing->status == 'overdue' ? 'text-danger fw-bold' : '' }}">
                                {{ $borrowing->due_date->format('M d, Y') }}
                            </td>
                            <td>
                                @if($borrowing->return_date)
                                    {{ $borrowing->return_date->format('M d, Y') }}
                                @else
                                    <span class="text-muted">-</span>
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
                                    @if($borrowing->fine && !$borrowing->fine->paid)
                                        <br><small class="text-danger">(Unpaid)</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array($borrowing->status, ['borrowed', 'overdue']))
                                    <form action="{{ route('librarian.borrowings.return', $borrowing) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" 
                                                onclick="return confirm('Mark this book as returned?')">
                                            <i class="fas fa-undo me-1"></i>Return
                                        </button>
                                    </form>
                                @endif
                                
                                @if($borrowing->fine && !$borrowing->fine->paid)
                                    <button type="button" class="btn btn-sm btn-warning" 
                                            onclick="payFine({{ $borrowing->fine->id }})">
                                        <i class="fas fa-dollar-sign me-1"></i>Pay
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-exchange-alt fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No borrowing records found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $borrowings->withQueryString()->links() }}
        </div>
    </div>
</div>

<!-- Overdue Check Form -->
<form id="overdue-form" action="{{ route('librarian.borrowings.check-overdue') }}" method="POST" class="d-none">
    @csrf
</form>

<!-- Pay Fine Form -->
<form id="pay-fine-form" action="" method="POST" class="d-none">
    @csrf
    @method('PUT')
</form>
@endsection

@push('scripts')
<script>
function checkOverdue() {
    if (confirm('Check for overdue books and calculate fines?')) {
        document.getElementById('overdue-form').submit();
    }
}

function payFine(fineId) {
    if (confirm('Mark this fine as paid?')) {
        const form = document.getElementById('pay-fine-form');
        form.action = `/librarian/fines/${fineId}/pay`;
        form.submit();
    }
}
</script>
@endpush