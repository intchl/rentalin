@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('header_title', 'Data Pelanggan Terdaftar')

@section('content')
<div class="container-fluid p-0">
    <!-- Header & Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Pelanggan Terdaftar</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $totalCustomers }} Pengguna</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-person-check-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Sedang Menyewa Unit</span>
                        <h4 class="fw-bold text-success mb-0">{{ $activeRenters }} Pengguna</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
        <form action="{{ route('admin.users.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama, email, nomor HP, SIM, atau alamat pengguna..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-funnel me-1"></i> Cari
                    </button>
                    @if(request()->filled('search'))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary rounded-3 px-3" title="Reset Pencarian">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data Pelanggan -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-4">Pelanggan</th>
                        <th>Kontak & Email</th>
                        <th>Nomor SIM</th>
                        <th>Alamat Lengkap</th>
                        <th>Status Sewa</th>
                        <th class="text-end pe-4">Total Booking</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">{{ $user->name }}</h6>
                                        <small class="text-muted">Terdaftar: {{ $user->created_at->format('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><i class="bi bi-envelope text-muted me-1"></i>{{ $user->email }}</div>
                                <div>
                                    <i class="bi bi-telephone text-success me-1"></i>
                                    @if($user->phone_number)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', preg_replace('/^0/', '62', $user->phone_number)) }}" target="_blank" class="text-decoration-none text-dark fw-semibold">
                                            {{ $user->phone_number }} <i class="bi bi-whatsapp text-success" style="font-size: 11px;"></i>
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 font-monospace">
                                    <i class="bi bi-card-text text-primary me-1"></i>
                                    {{ $user->sim_number ?? $user->driver_license_number ?? $user->no_sim ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted" style="max-width: 220px; display: inline-block;">
                                    <i class="bi bi-geo-alt text-danger me-1"></i>{{ $user->address ?? 'Alamat belum diisi' }}
                                </span>
                            </td>
                            <td>
                                @if($user->active_rentals > 0)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">
                                        <i class="bi bi-key-fill me-1"></i> {{ $user->active_rentals }} Sewa Aktif
                                    </span>
                                @else
                                    <span class="badge bg-light text-secondary border px-2 py-1">
                                        Tidak Ada Sewa
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <span class="fw-bold text-primary">{{ $user->total_rentals }}x</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                Tidak ditemukan data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($users->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection