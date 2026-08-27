@extends('layouts.admin')

@section('title', 'Data Sewa Aktif')
@section('header_title', 'Pemantauan Sewa Aktif')

@section('content')
<div class="container-fluid p-0">
    <!-- Header & Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-key-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Unit Sedang Disewa</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $totalActive }} Unit</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-4 bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                    </div>
                    <div>
                        <span class="text-muted small fw-medium">Melewati Batas Waktu (Overdue)</span>
                        <h4 class="fw-bold text-danger mb-0">{{ $totalOverdue }} Unit</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
        <form action="{{ route('admin.rentals.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari nama penyewa, no. HP, mobil, atau nomor plat..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="time_status" class="form-select bg-light">
                        <option value="">Semua Batas Waktu</option>
                        <option value="ongoing" {{ request('time_status') == 'ongoing' ? 'selected' : '' }}>Masih Berjalan (On Schedule)</option>
                        <option value="overdue" {{ request('time_status') == 'overdue' ? 'selected' : '' }}>Melewati Jadwal (Overdue)</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'time_status']))
                        <a href="{{ route('admin.rentals.index') }}" class="btn btn-outline-secondary rounded-3 px-3" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data Sewa Aktif -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-4">No. Booking</th>
                        <th>Data Penyewa</th>
                        <th>Armada Mobil</th>
                        <th>Jadwal Sewa</th>
                        <th>Sisa Waktu / Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($rentals as $item)
                        @php
                            $start = \Carbon\Carbon::parse($item->start_date);
                            $end = \Carbon\Carbon::parse($item->end_date);
                            $now = \Carbon\Carbon::now();
                            $isOverdue = $now->greaterThan($end);
                        @endphp
                        <tr>
                            <td class="ps-4 py-3">
                                <span class="fw-bold text-primary">#RENT-{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</span>
                                <small class="text-muted d-block">{{ $item->created_at->format('d/m/Y') }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->user->name }}</div>
                                <div class="text-muted">
                                    <i class="bi bi-telephone me-1"></i>{{ $item->user->phone_number ?? '-' }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                    <i class="bi bi-card-text me-1"></i>SIM: {{ $item->user->sim_number ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bg-light p-1 rounded-2 text-center" style="width: 50px; height: 38px;">
                                        <img src="{{ asset('img/cars/' . $item->car->image) }}" alt="{{ $item->car->brand }}" class="img-fluid h-100 object-fit-contain">
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $item->car->brand }} {{ $item->car->model }}</div>
                                        <span class="badge bg-light text-dark border">{{ $item->car->license_plate }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div><i class="bi bi-box-arrow-right text-success me-1"></i>{{ $start->translatedFormat('d M Y, H:i') }} WIB</div>
                                <div><i class="bi bi-box-arrow-left text-danger me-1"></i>{{ $end->translatedFormat('d M Y, H:i') }} WIB</div>
                            </td>
                            <td>
                                @if($isOverdue)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 mb-1">
                                        <i class="bi bi-exclamation-circle-fill me-1"></i> Telat {{ $end->diffForHumans($now, true) }}
                                    </span>
                                    <small class="text-danger d-block fw-semibold" style="font-size: 11px;">Denda 10%/jam berlaku</small>
                                @else
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 mb-1">
                                        <i class="bi bi-clock-history me-1"></i> Sisa {{ $now->diffForHumans($end, true) }}
                                    </span>
                                    <small class="text-muted d-block" style="font-size: 11px;">Masih Berjalan</small>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-car-front fs-2 d-block mb-2"></i>
                                Tidak ada data armada yang sedang disewa aktif saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($rentals->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $rentals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection