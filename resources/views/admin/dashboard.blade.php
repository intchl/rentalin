@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan')
@section('header_title', 'Ringkasan Statistik')

@section('content')
<div class="container-fluid p-0">
    <!-- 4 Kartu Metrik Statistik -->
    <div class="row g-3 mb-4">
        <!-- Total Mobil -->
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="bi bi-car-front-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Armada</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalCars }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobil Sedang Disewa -->
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="bi bi-key-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Sedang Disewa</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $rentedCars }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobil Tersedia -->
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="bi bi-check-circle-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Unit Tersedia</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $availableCars }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-xl-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Transaksi</span>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalTransactions }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Aktivitas Transaksi Terbaru -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
            <h6 class="fw-bold text-dark mb-0">Transaksi Sewa Terbaru</h6>
            <a href="{{ route('admin.rentals.index') }}" class="btn btn-sm btn-link text-decoration-none">Lihat Semua</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-4">No. Booking</th>
                        <th>Penyewa</th>
                        <th>Armada Mobil</th>
                        <th>Plat Nomor</th>
                        <th>Jadwal Sewa</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($recentRentals as $item)
                        <tr>
                            <td class="ps-4 fw-semibold text-primary">#RENT-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->user->name }}</div>
                                <div class="text-muted" style="font-size: 11px;">{{ $item->user->email }}</div>
                            </td>
                            <td>{{ $item->car->brand }} {{ $item->car->model }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $item->car->license_plate }}</span></td>
                            <td>
                                <div><i class="bi bi-box-arrow-right text-success me-1"></i>{{ \Carbon\Carbon::parse($item->start_date)->translatedFormat('d M Y, H:i') }}</div>
                                <div><i class="bi bi-box-arrow-left text-danger me-1"></i>{{ \Carbon\Carbon::parse($item->end_date)->translatedFormat('d M Y, H:i') }}</div>
                            </td>
                            <td>
                                @if($item->status === 'active')
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Sedang Disewa</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Selesai</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada aktivitas transaksi sewa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection