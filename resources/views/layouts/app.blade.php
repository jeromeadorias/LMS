<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Library Management System - @yield('title', 'Dashboard')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body { background: #f5f6fa; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #2c3e50 0%, #3498db 100%);
        }
        .nav-link {
            color: rgba(255,255,255,.8);
            transition: all 0.3s;
        }
        .nav-link:hover { color: white; background: rgba(255,255,255,.1); transform: translateX(5px); }
        .nav-link.active { color: white; background: rgba(255,255,255,.2); }
        .card { border: none; border-radius: 10px; box-shadow: 0 0 20px rgba(0,0,0,.1); transition: transform 0.3s; }
        .card:hover { transform: translateY(-5px); }
        .stat-card { background: linear-gradient(45deg, #3498db, #2980b9); color: white; }
        .btn-action { border-radius: 20px; padding: 5px 15px; }
        .table-hover tbody tr:hover { background-color: rgba(52, 152, 219, 0.05); }
        .badge { padding: 5px 10px; border-radius: 20px; }
        .search-box { border-radius: 25px; padding-left: 20px; border: 2px solid #e0e0e0; }
        .search-box:focus { box-shadow: none; border-color: #3498db; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 px-0">
                <div class="sidebar">
                    <div class="text-center py-4">
                        <i class="fas fa-book-open text-white fa-3x mb-3"></i>
                        <h5 class="text-white">Library System</h5>
                        <p class="text-white-50 small">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                    
                    <nav class="nav flex-column mt-3">
                        <!-- Dashboard -->
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>

                        <!-- Books (accessible to both roles) -->
                        <a class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}" 
                           href="{{ route('books.index') }}">
                            <i class="fas fa-book me-2"></i> Books
                        </a>

                        {{-- Librarian Navigation --}}
                        @if(auth()->user()->role === 'librarian')
                            <a class="nav-link {{ request()->is('librarian/borrowings') ? 'active' : '' }}" 
                               href="{{ url('librarian/borrowings') }}">
                                <i class="fas fa-exchange-alt me-2"></i> Borrowings
                            </a>

                            <a class="nav-link {{ request()->is('librarian/reports/borrowed') ? 'active' : '' }}" 
                               href="{{ url('librarian/reports/borrowed') }}">
                                <i class="fas fa-chart-bar me-2"></i> Reports
                            </a>

                            <a class="nav-link {{ request()->is('librarian/books/create') ? 'active' : '' }}" 
                               href="{{ url('librarian/books/create') }}">
                                <i class="fas fa-plus me-2"></i> Add Book
                            </a>
                        @endif

                        {{-- Student Navigation --}}
                        @if(auth()->user()->role === 'student')
                            <a class="nav-link {{ request()->is('student/borrowings') ? 'active' : '' }}" 
                               href="{{ url('student/borrowings') }}">
                                <i class="fas fa-book-reader me-2"></i> My Borrowings
                            </a>

                            <a class="nav-link {{ request()->routeIs('reports.user-history') ? 'active' : '' }}" 
                               href="{{ route('reports.user-history', auth()->user()) }}">
                                <i class="fas fa-history me-2"></i> Reading History
                            </a>
                        @endif

                        <!-- Logout -->
                        <a class="nav-link" href="#" 
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </nav>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 px-4 py-3">
                <!-- Top Navigation -->
                <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow-sm mb-4">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                                       data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-user-circle me-1"></i>
                                        {{ auth()->user()->name }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i> Settings</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>

                <!-- Page Title & Actions -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="fw-bold">@yield('page-title', 'Dashboard')</h2>
                    @yield('page-actions')
                </div>

                <!-- Alerts -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Main Content -->
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    @stack('scripts')
</body>
</html>