@extends('layouts.admin')

@section('title', 'Rekap Pengembalian')
@section('header_title', 'Rekap Pengembalian & Pendapatan')

@section('content')
<div class="container-fluid p-0">
    <!-- Header & Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-wallet2 fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Pendapatan Sewa</span>
                        <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-check2-circle fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Total Unit Selesai Dikembalikan</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $totalReturned }} Transaksi</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
        <form action="{{ route('admin.returns.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <!-- Search Input -->
                <div class="col-lg-4 col-md-12">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama, mobil, plat, atau ID invoice..." value="{{ request('search') }}">
                    </div>
                </div>

                <!-- Filter Tanggal Mulai -->
                <div class="col-lg-3 col-md-6">
                    <input type="date" name="start_date" class="form-control bg-light" value="{{ request('start_date') }}" title="Dari Tanggal Kembali">
                </div>

                <!-- Filter Tanggal Selesai -->
                <div class="col-lg-3 col-md-6">
                    <input type="date" name="end_date" class="form-control bg-light" value="{{ request('end_date') }}" title="Sampai Tanggal Kembali">
                </div>

                <!-- Submit & Reset -->
                <div class="col-lg-2 col-md-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'start_date', 'end_date']))
                        <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary rounded-3 px-3" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Rekapitulasi Pengembalian -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-4">No. Invoice</th>
                        <th>Data Penyewa</th>
                        <th>Armada Mobil</th>
                        <th>Waktu Pengembalian</th>
                        <th>Durasi Sewa</th>
                        <th>Total Biaya Dibayar</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($returns as $item)
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="fw-bold text-primary">#INV-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <small class="text-muted d-block">Ref: #RENT-{{ str_pad($item->rental_id, 5, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->rental->user->name }}</div>
                                <div class="text-muted" style="font-size: 11px;">
                                    <i class="bi bi-telephone me-1"></i>{{ $item->rental->user->phone_number ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $item->rental->car->brand }} {{ $item->rental->car->model }}</div>
                                <span class="badge bg-light text-dark border">{{ $item->rental->car->license_plate }}</span>
                            </td>
                            <td>
                                <span class="text-dark">{{ \Carbon\Carbon::parse($item->return_date)->translatedFormat('d M Y, H:i') }} WIB</span>
                                <small class="text-muted d-block">Mulai: {{ \Carbon\Carbon::parse($item->rental->start_date)->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1">
                                    {{ $item->total_days }} Hari
                                </span>
                            </td>
                            <td>
                                <strong class="text-success fs-6">Rp {{ number_format($item->total_fee, 0, ',', '.') }}</strong>
                                <span class="badge bg-success-subtle text-success border border-success-subtle d-block mt-1" style="width: fit-content; font-size: 10px;">Lunas</span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('user.return.invoice', $item->id) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-3">
                                    <i class="bi bi-receipt me-1"></i> Invoice
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada riwayat pengembalian mobil.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($returns->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $returns->links() }}
            </div>
        @endif
    </div>
</div>
@endsection