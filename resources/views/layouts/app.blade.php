<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Rentalin - Sewa Mobil Terpercaya')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons & Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

</head>
<body>
    <!-- Navbar -->
    <nav class="navbar main-nav fixed-top py-3 navbar-expand-lg bg-white border-bottom shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="fa-solid fa-car-side text-primary fs-3"></i>
                <span class="fs-4 fw-bold text-primary">Rentalin.</span>
            </a>
            
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('home') }}" class="nav-link text-secondary">Beranda</a>
                <a href="{{ url('/#armada') }}" class="nav-link text-secondary">Armada</a>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary px-3 btn-sm rounded-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary-rent btn-sm">Daftar</a>
                @endguest

                @auth
                    <!-- Dropdown Profil Pengguna -->
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2 border rounded-pill px-3 py-1 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="fw-bold text-dark">
                                {{ Str::upper(explode(' ', Auth::user()->name)[0]) }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-3 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <small class="text-muted d-block">Masuk sebagai:</small>
                                <span class="fw-semibold small text-dark">{{ Auth::user()->name }}</span>
                            </li>

                            @if(Auth::user()->role === 'admin')
                                <li>
                                    <a class="dropdown-item py-2 small" href="{{ route('admin.dashboard') }}">
                                        <i class="bi bi-speedometer2 text-warning me-2"></i> Dashboard Admin
                                    </a>
                                </li>
                            @else
                                <li>
                                    <a class="dropdown-item py-2 small" href="/sewa-saya">
                                        <i class="bi bi-car-front text-primary me-2"></i> Sewa Saya
                                    </a>
                                </li>
                            @endif

                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 small text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Keluar
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content Injection -->
    <div style="padding-top: 80px;">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });
    </script>
    @stack('scripts')
</body>
</html>