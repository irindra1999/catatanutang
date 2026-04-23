<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Informasi Pencatatan Hutang')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --bg-color: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            padding-bottom: 80px; /* Space for bottom nav on mobile */
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        
        .card:active {
            transform: scale(0.98);
        }

        .card-header {
            background-color: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            font-weight: 600;
        }

        /* Navbar Styling */
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color)) !important;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }

        /* Mobile Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            background: white;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
            z-index: 1030;
            padding: 12px 0;
            border-top-left-radius: 20px;
            border-top-right-radius: 20px;
        }

        .nav-link-mobile {
            color: #adb5bd;
            text-align: center;
            font-size: 0.75rem;
            text-decoration: none;
            transition: color 0.3s;
        }

        .nav-link-mobile i {
            font-size: 1.4rem;
            display: block;
            margin-bottom: 2px;
        }

        .nav-link-mobile.active {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* FAB (Floating Action Button) */
        .fab-main {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.4);
            z-index: 1040;
            border: none;
            transition: transform 0.3s;
        }

        .fab-main:hover {
            transform: rotate(45deg);
        }

        /* Responsive Utilities */
        @media (min-width: 768px) {
            body {
                padding-bottom: 0;
            }
            .bottom-nav {
                display: none;
            }
        }
        
        @media (max-width: 767px) {
            .navbar-collapse {
                display: none !important; /* Force hide top menu on mobile */
            }
            .navbar-toggler {
                display: none; /* Hide toggler */
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #ccc; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #aaa; 
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Desktop Navbar -->
    <nav class="navbar navbar-expand-md navbar-dark bg-primary sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-person-vcard me-2"></i>SI Hutang
            </a>
            
            <!-- Desktop Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('debts.*') ? 'active' : '' }}" href="{{ route('debts.index') }}">Catatan Hutang</a>
                    </li>
                    <li class="nav-item ms-3">
                         <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3 mt-1">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
            
            <!-- Mobile User Info (Simple) -->
            <div class="d-md-none text-white">
                <small>Halo, {{ Auth::user()->name }}</small>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Flash Messages -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Mobile Bottom Navigation -->
    <div class="bottom-nav d-md-none d-flex justify-content-around align-items-center">
        <a href="{{ route('dashboard') }}" class="nav-link-mobile {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door{{ request()->routeIs('dashboard') ? '-fill' : '' }}"></i>
            Home
        </a>
        <a href="{{ route('debts.index') }}" class="nav-link-mobile {{ request()->routeIs('debts.*') ? 'active' : '' }}">
            <i class="bi bi-person-lines-fill"></i>
            Hutang
        </a>
        <form action="{{ route('logout') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="bg-transparent border-0 nav-link-mobile">
                <i class="bi bi-box-arrow-right"></i>
                Keluar
            </button>
        </form>
    </div>

    <!-- Watermark / Footer -->
    <div class="text-center py-3 text-muted small d-none d-md-block">
        &copy; {{ date('Y') }} Created by &bull; Indra Rudiansyah
    </div>
    <div class="text-center pb-5 mb-5 text-muted small d-md-none">
        Buatan Indra
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
