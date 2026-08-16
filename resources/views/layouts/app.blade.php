<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bank Sampah Guyub Rukun')</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts: Lora (Traditional Serif) & Inter (Modern Sans-serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --village-forest: #2D5A27;
            --village-forest-hover: #22451E;
            --village-earth: #8B5A2B;
            --village-cream: #FAF6F0;
            --village-parchment: #F0E5D8;
            --village-dark: #3E362E;
            --font-traditional: 'Lora', Georgia, serif;
            --font-ui: 'Inter', system-ui, sans-serif;
        }

        body {
            background-color: var(--village-cream);
            color: var(--village-dark);
            font-family: var(--font-ui);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, h5, h6, .font-traditional {
            font-family: var(--font-traditional);
            font-weight: 600;
        }

        /* Navbar Styling */
        .navbar-custom {
            background-color: var(--village-forest);
            border-bottom: 4px solid var(--village-earth);
        }
        .navbar-custom .navbar-brand {
            font-family: var(--font-traditional);
            color: #ffffff;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
        }
        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
        }
        .navbar-custom .nav-link:hover, 
        .navbar-custom .nav-link.active {
            color: #ffffff;
            text-decoration: underline;
            text-underline-offset: 6px;
        }

        /* Card Styling */
        .card-custom {
            background-color: #ffffff;
            border: 1px solid var(--village-parchment);
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(62, 54, 46, 0.05);
        }
        .card-header-custom {
            background-color: var(--village-parchment);
            color: var(--village-dark);
            border-bottom: 2px solid var(--village-earth);
            font-family: var(--font-traditional);
            font-weight: 600;
        }

        /* Button Styling */
        .btn-forest {
            background-color: var(--village-forest);
            color: #ffffff;
            font-family: var(--font-traditional);
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }
        .btn-forest:hover {
            background-color: var(--village-forest-hover);
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(45, 90, 39, 0.2);
        }
        .btn-earth {
            background-color: var(--village-earth);
            color: #ffffff;
            font-family: var(--font-traditional);
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            transition: all 0.2s ease-in-out;
        }
        .btn-earth:hover {
            background-color: #724921;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(139, 90, 43, 0.2);
        }

        /* Custom Input Styles (Override Default Bootstrap) */
        .form-control, .form-select {
            background-color: #ffffff;
            border: 1.5px solid #D9C8B5;
            border-radius: 8px;
            padding: 10px 14px;
            color: var(--village-dark);
            font-size: 0.95rem;
            transition: all 0.2s ease-in-out;
        }
        .form-control:focus, .form-select:focus {
            background-color: #FFFDFB;
            border-color: var(--village-forest);
            color: var(--village-dark);
            box-shadow: 0 0 0 3px rgba(45, 90, 39, 0.15);
            outline: none;
        }
        .form-control::placeholder {
            color: #a49685;
            opacity: 0.8;
        }
        .input-group-text {
            background-color: var(--village-parchment);
            border: 1.5px solid #D9C8B5;
            border-right: none;
            color: var(--village-earth);
            font-weight: 500;
        }
        .input-group > .form-control {
            border-left: none;
        }
        .form-control-sm, .form-select-sm {
            padding: 6px 10px;
            font-size: 0.875rem;
            border-radius: 6px;
        }

        /* Mobile Responsive Navbar Override */
        @media (max-width: 991.98px) {
            .navbar-nav {
                padding: 15px 0 10px 0;
                align-items: stretch !important; /* Stretch elements to full width */
            }
            .navbar-nav .nav-item {
                width: 100%;
                padding: 8px 0;
                border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            }
            .navbar-nav .nav-item:last-child {
                border-bottom: none;
            }
            .navbar-nav .nav-link {
                padding: 4px 0;
            }
            .navbar-nav .btn {
                width: 100%;
                display: block;
                text-align: center;
                margin-top: 5px;
            }
            .mobile-user-greet {
                display: block;
                margin-bottom: 10px;
                text-align: center;
                color: rgba(255, 255, 255, 0.7);
            }
        }

        /* Village Accent Pattern (subtle border/divider) */
        .village-divider {
            height: 4px;
            background: repeating-linear-gradient(
                -45deg,
                var(--village-earth),
                var(--village-earth) 10px,
                var(--village-forest) 10px,
                var(--village-forest) 20px
            );
            border: none;
        }

        /* Footer */
        footer {
            background-color: var(--village-dark);
            color: var(--village-parchment);
            font-family: var(--font-traditional);
            border-top: 5px solid var(--village-earth);
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('landing') }}">
                <i class="bi bi-recycle me-2 text-warning"></i>
                <span>Bank Sampah <span class="text-warning">{{ $village['village_name'] }}</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('landing') ? 'active' : '' }}" href="{{ route('landing') }}">Beranda</a>
                    </li>
                    
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ Route::is('warga.dashboard') ? 'active' : '' }}" href="{{ route('warga.dashboard') }}">Buku Tabungan Saya</a>
                            </li>
                        @endif
                        
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <span class="text-white-50 me-2 d-block d-lg-inline text-center mb-2 mb-lg-0">Hai, {{ explode(' ', Auth::user()->name)[0] }}</span>
                            <a href="{{ route('logout') }}" class="btn btn-outline-light btn-sm font-traditional px-3"
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Keluar <i class="bi bi-box-arrow-right ms-1"></i>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a class="btn btn-warning text-dark fw-bold font-traditional px-4 shadow-sm" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sistem
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container my-5 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show card-custom border-success border-start border-4 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill text-success fs-4 me-2"></i>
                    <div>
                        <strong>Berhasil!</strong> {{ session('success') }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show card-custom border-danger border-start border-4 mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill text-danger fs-4 me-2"></i>
                    <div>
                        <strong>Gagal!</strong> {{ session('error') }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="py-4 mt-auto text-center">
        <div class="container">
            <p class="mb-1 font-traditional fs-5">🌱 Bank Sampah "Guyub Rukun" {{ $village['village_name'] }}</p>
            <p class="mb-0 text-white-50 small">&copy; 2026. Dikelola secara swadaya demi desa yang asri, bersih, dan sejahtera.</p>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
