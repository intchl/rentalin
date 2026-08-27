<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Rentalin</title>

    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }
        .main-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .nav-link-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 18px;
            color: #64748b;
            font-weight: 500;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }
        .nav-link-admin:hover, .nav-link-admin.active {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }
        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            height: 70px;
        }
    </style>
</head>
<body>

    <!-- Sidebar Admin -->
    <aside class="sidebar p-3 d-flex flex-column justify-content-between">
        <div>
            <!-- Brand Logo -->
            <div class="d-flex align-items-center gap-2 px-2 py-3 mb-3 border-bottom">
                <i class="fa-solid fa-car-side text-primary fs-3"></i>
                <span class="fs-4 fw-bold text-dark">Rentalin<span class="text-primary">.</span></span>
                <span class="badge bg-primary-subtle text-primary ms-auto small">Admin</span>
            </div>

            <!-- Navigation Links -->
            <nav class="nav flex-column">
                <a href="{{ route('admin.dashboard') }}" class="nav-link-admin {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill fs-5"></i> Dashboard
                </a>
                <a href="{{ route('admin.cars.index') }}" class="nav-link-admin {{ request()->routeIs('admin.cars.*') ? 'active' : '' }}">
                    <i class="bi bi-car-front-fill fs-5"></i> Kelola Mobil
                </a>
                <a href="{{ route('admin.rentals.index') }}" class="nav-link-admin {{ request()->routeIs('admin.rentals.*') ? 'active' : '' }}">
                    <i class="bi bi-clock-history fs-5"></i> Data Sewa Aktif
                </a>
                <a href="{{ route('admin.returns.index') }}" class="nav-link-admin {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff fs-5"></i> Rekap Pengembalian
                </a>
                <a href="{{ route('admin.users.index') }}" class="nav-link-admin {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people-fill fs-5"></i> Data Pelanggan
                </a>
            </nav>
        </div>

        <!-- User Info & Logout -->
        <div class="border-top pt-3">
            <div class="d-flex align-items-center gap-3 px-2 mb-3">
                <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center fw-bold" style="width: 40px; height: 40px;">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="overflow-hidden">
                    <h6 class="mb-0 fw-semibold text-truncate small">{{ Auth::user()->name ?? 'Administrator' }}</h6>
                    <small class="text-muted d-block text-truncate" style="font-size: 11px;">{{ Auth::user()->email ?? 'admin@rentalin.id' }}</small>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 btn-sm rounded-3">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-wrapper">
        <header class="top-navbar px-4 d-flex align-items-center justify-content-between">
            <h5 class="fw-bold m-0 text-dark">@yield('header_title', 'Dashboard')</h5>
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3">
                <i class="bi bi-box-arrow-up-right me-1"></i> Lihat Halaman User
            </a>
        </header>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>