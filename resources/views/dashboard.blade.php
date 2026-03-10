@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Dashboard</h2>

@if(auth()->user()->role == 'admin')

{{-- ================= ADMIN DASHBOARD ================= --}}

<div class="row">
<div class="col-md-3 mb-4">
<div class="card bg-primary text-white">
<div class="card-body">
<h6>Total Books</h6>
<h3>{{ \App\Models\Book::count() }}</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-success text-white">
<div class="card-body">
<h6>Total Students</h6>
<h3>{{ \App\Models\User::where('role','student')->count() }}</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-warning text-white">
<div class="card-body">
<h6>Borrowed Books</h6>
<h3>{{ \App\Models\Borrowing::where('status','borrowed')->count() }}</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-danger text-white">
<div class="card-body">
<h6>Overdue Books</h6>
<h3>{{ \App\Models\Borrowing::where('status','overdue')->count() }}</h3>
</div>
</div>
</div>
</div>

{{-- Recent Borrowings --}}
<div class="card">
<div class="card-header">
<h5>Recent Borrowings</h5>
</div>
<div class="card-body">
<table class="table table-bordered">
<thead>
<tr>
<th>Student</th>
<th>Book</th>
<th>Borrow Date</th>
<th>Due Date</th>
<th>Status</th>
</tr>
</thead>
<tbody>
@foreach(\App\Models\Borrowing::latest()->take(5)->get() as $borrow)
<tr>
<td>{{ $borrow->user->name }}</td>
<td>{{ $borrow->book->title }}</td>
<td>{{ $borrow->borrow_date }}</td>
<td>{{ $borrow->due_date }}</td>
<td>
<span class="badge bg-{{ $borrow->status == 'overdue' ? 'danger' : 'success' }}">
{{ ucfirst($borrow->status) }}
</span>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>

@else

{{-- ================= STUDENT DASHBOARD ================= --}}

@php
$currentBorrowings = \App\Models\Borrowing::where('user_id', auth()->id())
->whereIn('status', ['borrowed','overdue'])
->with('book')
->get();

$overdueCount = $currentBorrowings->where('status','overdue')->count();

$totalFines = \App\Models\Fine::where('user_id', auth()->id())
->where('paid',false)
->sum('amount');
@endphp

<div class="row">
<div class="col-md-3 mb-4">
<div class="card bg-primary text-white">
<div class="card-body">
<h6>Currently Reading</h6>
<h3>{{ $currentBorrowings->count() }}</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-warning text-white">
<div class="card-body">
<h6>Overdue Books</h6>
<h3>{{ $overdueCount }}</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-danger text-white">
<div class="card-body">
<h6>Pending Fines</h6>
<h3>${{ number_format($totalFines,2) }}</h3>
</div>
</div>
</div>

<div class="col-md-3 mb-4">
<div class="card bg-success text-white">
<div class="card-body">
<h6>Quick Actions</h6>
<a href="{{ route('books.index') }}" class="btn btn-light btn-sm">
Browse Books
</a>
</div>
</div>
</div>
</div>

{{-- Borrowed Books Preview --}}
<div class="card mt-3">
<div class="card-header d-flex justify-content-between">
<h5>My Borrowings</h5>

{{-- FIXED: Use direct URL instead of route name --}}
<a href="/student/borrowings" class="btn btn-primary btn-sm">
View All
</a>
</div>

<div class="card-body">
@if($currentBorrowings->count() > 0)
<table class="table table-hover">
<thead>
<tr>
<th>Book</th>
<th>Borrow Date</th>
<th>Due Date</th>
<th>Status</th>
<th>Days Left</th>
</tr>
</thead>
<tbody>
@foreach($currentBorrowings->take(5) as $borrow)
@php
$today = \Carbon\Carbon::now();
$dueDate = $borrow->due_date;
$daysLeft = $today->diffInDays($dueDate,false);
@endphp
<tr>
<td>
<strong>{{ $borrow->book->title }}</strong>
<br>
<small>{{ $borrow->book->author }}</small>
</td>
<td>{{ $borrow->borrow_date }}</td>
<td>{{ $borrow->due_date }}</td>
<td>
<span class="badge bg-{{ $borrow->status == 'overdue' ? 'danger' : 'warning' }}">
{{ ucfirst($borrow->status) }}
</span>
</td>
<td>
@if($daysLeft < 0)
<span class="text-danger">
{{ abs($daysLeft) }} days overdue
</span>
@else
<span class="text-success">
{{ $daysLeft }} days left
</span>
@endif
</td>
</tr>
@endforeach
</tbody>
</table>
@else
<div class="text-center p-4">
<h5>No Borrowed Books</h5>
<a href="{{ route('books.index') }}" class="btn btn-primary mt-2">
Browse Books
</a>
</div>
@endif
</div>
</div>

@endif

</div>

@endsection