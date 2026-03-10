@extends('layouts.app')

@section('title', 'Popular Books Report')
@section('page-title', 'Most Popular Books')

@section('content')
<div class="row">
    @foreach($popularBooks as $index => $book)
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px;">
                                <h4 class="mb-0">#{{ $index + 1 }}</h4>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">{{ $book->title }}</h5>
                            <p class="text-muted mb-0">by {{ $book->author }}</p>
                        </div>
                        <div class="text-end">
                            <h3 class="text-primary mb-0">{{ $book->borrowings_count }}</h3>
                            <small class="text-muted">times borrowed</small>
                        </div>
                    </div>
                    
                    <div class="progress mt-3" style="height: 10px;">
                        @php
                            $maxBorrowings = $popularBooks->max('borrowings_count');
                            $percentage = $maxBorrowings > 0 
                                ? ($book->borrowings_count / $maxBorrowings) * 100 
                                : 0;
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Borrowing Statistics</h5>
    </div>
    <div class="card-body">
        <canvas id="borrowingChart" style="max-height: 400px;"></canvas>
    </div>
</div>
@endsection

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('borrowingChart').getContext('2d');
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($popularBooks->pluck('title')) !!},
            datasets: [{
                label: 'Number of Times Borrowed',
                data: {!! json_encode($popularBooks->pluck('borrowings_count')) !!},
                backgroundColor: 'rgba(52, 152, 219, 0.8)',
                borderColor: 'rgba(52, 152, 219, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>
@endpush