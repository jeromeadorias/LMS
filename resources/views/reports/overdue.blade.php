@extends('layouts.app')

@section('title', 'Overdue Books Report')
@section('page-title', 'Overdue Books List')

@section('content')
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Overdue</h6>
                <h3 class="text-white">{{ $overdueBooks->count() }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <h6 class="text-white-50">Total Fines</h6>
                <h3 class="text-white">${{ number_format($totalFines, 2) }}</h3>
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
                        <th>Days Overdue</th>
                        <th>Fine Amount</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($overdueBooks as $borrowing)
                        <tr>
                            <td>{{ $borrowing->book->title }}</td>
                            <td>{{ $borrowing->book->author }}</td>
                            <td>{{ $borrowing->user->name }}</td>
                            <td>{{ $borrowing->user->student_id ?? 'N/A' }}</td>
                            <td>{{ $borrowing->borrow_date->format('M d, Y') }}</td>
                            <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                            <td>
                                <span class="badge bg-danger">{{ $borrowing->days_overdue }} days</span>
                            </td>
                            <td>
                                <span class="text-danger">${{ number_format($borrowing->fine, 2) }}</span>
                            </td>
                            <td>
                                @if($borrowing->status == 'overdue')
                                    <span class="badge bg-danger">Overdue</span>
                                @else
                                    <span class="badge bg-warning">Due Soon</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                <p class="text-muted mb-0">No overdue books! Great job!</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-3">
            <button class="btn btn-primary" onclick="sendReminders()">
                <i class="fas fa-envelope me-2"></i>Send Reminders
            </button>
        </div>
    </div>
</div>

<form id="reminder-form" action="{{ route('reports.send-reminders') }}" method="POST" class="d-none">
    @csrf
</form>
@endsection

@push('scripts')
<script>
function sendReminders() {
    if (confirm('Send reminder emails to all students with overdue books?')) {
        document.getElementById('reminder-form').submit();
    }
}
</script>
@endpush