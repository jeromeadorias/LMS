@extends('layouts.app')

@section('title', 'Borrowings')
@section('page-title', 'Borrowing Management')

@section('page-actions')
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>New Borrowing
    </a>
    <button type="button" class="btn btn-warning" onclick="checkOverdue()">
        <i class="fas fa-exclamation-triangle me-2"></i>Check Overdue
    </button>
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link {{ !request('status') || request('status') == 'all' ? 'active' : '' }}" 
                   href="{{ route('borrowings.index') }}">
                    All
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'borrowed' ? 'active' : '' }}" 
                   href="{{ route('borrowings.index', ['status' => 'borrowed']) }}">
                    Borrowed
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'overdue' ? 'active' : '' }}" 
                   href="{{ route('borrowings.index', ['status' => 'overdue']) }}">
                    Overdue
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request('status') == 'returned' ? 'active' : '' }}" 
                   href="{{ route('borrowings.index', ['status' => 'returned']) }}">
                    Returned
                </a>
            </li>
        </ul>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Borrower</th>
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
                            <td>
                                {{ $borrowing->user->name }}<br>
                                <small class="text-muted">{{ $borrowing->user->student_id ?? 'N/A' }}</small>
                            </td>
                            <td>{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td>
                                {{ $borrowing->due_date->format('M d, Y') }}
                                @if($borrowing->status == 'borrowed' && now() > $borrowing->due_date)
                                    <br><span class="badge bg-danger">Overdue</span>
                                @endif
                            </td>
                            <td>
                                @if($borrowing->return_date)
                                    {{ $borrowing->return_date->format('M d, Y') }}
                                @else
                                    <span class="text-muted">Not returned</span>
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
                                        <br><small class="text-danger">Unpaid</small>
                                    @endif
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($borrowing->status != 'returned')
                                    <form action="{{ route('borrowings.return', $borrowing) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success" 
                                                onclick="return confirm('Mark this book as returned?')">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>
                                @endif
                                
                                @if($borrowing->fine && !$borrowing->fine->paid)
                                    <button type="button" class="btn btn-sm btn-warning" 
                                            onclick="payFine({{ $borrowing->fine->id }})">
                                        <i class="fas fa-dollar-sign"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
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
<form id="overdue-form" action="{{ route('borrowings.check-overdue') }}" method="POST" class="d-none">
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
        form.action = `/fines/${fineId}/pay`;
        form.submit();
    }
}
</script>
@endpush