@extends('layouts.app')

@section('title', 'Books')
@section('page-title', 'Book Collection')

@section('page-actions')
@if(auth()->user()->role === 'librarian')
<a href="{{ route('books.create') }}" class="btn btn-primary">
    <i class="fas fa-plus me-2"></i>Add New Book
</a>
@endif
@endsection

@section('content')

<!-- Search and Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('books.index') }}" method="GET" class="row g-3">

            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text"
                           class="form-control search-box"
                           name="search"
                           placeholder="Search by title, author, or ISBN..."
                           value="{{ request('search') }}">
                </div>
            </div>

            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="damaged" {{ request('status') == 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Books Grid -->
<div class="row">
@forelse($books as $book)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5 class="card-title mb-0">{{ $book->title }}</h5>
                    <span class="badge bg-{{ $book->status === 'available' ? 'success' : ($book->status === 'damaged' ? 'warning' : 'danger') }}">
                        {{ ucfirst($book->status) }}
                    </span>
                </div>

                <h6 class="card-subtitle mb-3 text-muted">
                    <i class="fas fa-user me-1"></i>{{ $book->author }}
                </h6>

                <p class="card-text small">
                    <i class="fas fa-barcode me-2 text-muted"></i>
                    <span class="text-muted">ISBN:</span> {{ $book->isbn }}
                </p>

                <!-- Availability Bar -->
                <div class="mb-3">
                    <div class="progress" style="height:5px">
                        @php
                            $percentage = $book->quantity > 0 ? ($book->available_quantity / $book->quantity) * 100 : 0;
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                    </div>
                    <small class="text-muted">{{ $book->available_quantity }} of {{ $book->quantity }} available</small>
                </div>

                @if($book->description)
                    <p class="card-text small text-muted">{{ Str::limit($book->description, 100) }}</p>
                @endif
            </div>

            <!-- Card Footer -->
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">

                    {{-- STUDENT BORROW BUTTON --}}
                    @if(auth()->user()->role === 'student' && $book->isAvailable())
                        {{-- FIXED: Using direct URL instead of route name --}}
                        <form action="/student/borrowings" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <button type="submit" class="btn btn-sm btn-success"
                                    onclick="return confirm('Borrow this book for 14 days?')">
                                <i class="fas fa-bookmark me-1"></i>Borrow
                            </button>
                        </form>
                    @elseif(auth()->user()->role === 'student')
                        <button class="btn btn-sm btn-secondary" disabled>Not Available</button>
                    @endif

                    {{-- LIBRARIAN ACTIONS --}}
                    @if(auth()->user()->role === 'librarian')
                        <div class="btn-group" role="group">
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-edit"></i>
                            </a>

                            <button type="button" class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete({{ $book->id }})">
                                <i class="fas fa-trash"></i>
                            </button>

                            @if($book->status === 'available')
                                <form action="{{ route('books.mark-damaged', $book) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            onclick="return confirm('Mark this book as damaged?')">
                                        <i class="fas fa-exclamation-triangle"></i>
                                    </button>
                                </form>
                            @endif
                        </div>

                        <form id="delete-form-{{ $book->id }}" action="{{ route('books.destroy', $book) }}" method="POST" class="d-none">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endif

                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-book-open fa-4x text-muted mb-3"></i>
            <h5>No Books Found</h5>
            <p class="text-muted">Try adjusting your search or filter criteria.</p>
        </div>
    </div>
@endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $books->withQueryString()->links() }}
</div>

@endsection

@push('scripts')
<script>
function confirmDelete(bookId) {
    if(confirm('Are you sure you want to delete this book? This action cannot be undone.')) {
        document.getElementById('delete-form-' + bookId).submit();
    }
}
</script>
@endpush