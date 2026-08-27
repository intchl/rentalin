@extends('layouts.app')

@section('title', 'Invoice Pengembalian - Rentalin')

@section('content')
<div class="container py-5 my-3">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <!-- Header Struk -->
                <div class="bg-primary text-white p-4 text-center">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white text-primary rounded-circle mb-2" style="width: 50px; height: 50px;">
                        <i class="bi bi-receipt-cutoff fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Bukti Pengembalian & Tagihan</h4>
                    <span class="small opacity-75">No. Invoice: #INV-{{ str_pad($carReturn->id, 5, '0', STR_PAD_LEFT) }}</span>
                </div>

                <!-- Body Struk -->
                <div class="p-4 p-md-5 bg-white">
                    <div class="row g-3 mb-4 pb-3 border-bottom">
                        <div class="col-6">
                            <small class="text-muted d-block">Penyewa:</small>
                            <strong class="text-dark">{{ $carReturn->rental->user->name }}</strong>
                        </div>
                        <div class="col-6 text-end">
                            <small class="text-muted d-block">Status Pengembalian:</small>
                            <span class="badge bg-success-subtle text-success border">Selesai & Lunas</span>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3">Detail Kendaraan & Durasi Pemakaian</h6>
                    <div class="bg-light p-3 rounded-3 mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Kendaraan:</span>
                            <strong class="text-dark">{{ $carReturn->rental->car->brand }} {{ $carReturn->rental->car->model }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Nomor Plat:</span>
                            <strong class="text-dark">{{ $carReturn->rental->car->license_plate }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Waktu Mulai:</span>
                            <span class="text-dark">{{ \Carbon\Carbon::parse($carReturn->rental->start_date)->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Waktu Kembali:</span>
                            <span class="text-dark">{{ \Carbon\Carbon::parse($carReturn->return_date)->translatedFormat('d M Y, H:i') }} WIB</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top">
                            <span class="text-muted">Total Durasi Waktu:</span>
                            <strong class="text-primary">{{ $totalHours }} Jam ({{ $baseDays }} Hari {{ $extraHours > 0 ? '+ ' . $extraHours . ' Jam' : '' }})</strong>
                        </div>
                    </div>

                    <h6 class="fw-bold text-dark mb-3">Rincian Pembayaran</h6>
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between px-0">
                            <div>
                                <span class="d-block">Sewa Pokok ({{ $baseDays }} Hari)</span>
                                <small class="text-muted">Rp {{ number_format($carReturn->rental->car->rental_rate_per_day, 0, ',', '.') }} x {{ $baseDays }} hari</small>
                            </div>
                            <span class="fw-semibold">Rp {{ number_format($baseFee, 0, ',', '.') }}</span>
                        </li>

                        @if($extraHours > 0)
                            <li class="list-group-item d-flex justify-content-between px-0 text-danger-emphasis">
                                <div>
                                    <span class="d-block">Tambahan Waktu ({{ $extraHours }} Jam)</span>
                                    <small class="text-muted">5% x Rp {{ number_format($carReturn->rental->car->rental_rate_per_day, 0, ',', '.') }} = Rp {{ number_format($hourlyExtraRate, 0, ',', '.') }}/jam</small>
                                </div>
                                <span class="fw-semibold">+ Rp {{ number_format($extraFee, 0, ',', '.') }}</span>
                            </li>
                        @endif

                        <li class="list-group-item d-flex justify-content-between px-0 fw-bold fs-5 text-primary border-top pt-3">
                            <span>Total Biaya Akhir</span>
                            <span>Rp {{ number_format($carReturn->total_fee, 0, ',', '.') }}</span>
                        </li>
                    </ul>

                    <div class="d-flex gap-2">
                        @if(Auth::check() && Auth::user()->role === 'admin')
                            <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary w-100 py-2">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Rekap Admin
                            </a>
                        @else
                            <a href="{{ route('user.rentals') }}" class="btn btn-outline-secondary w-100 py-2">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Sewa Saya
                            </a>
                        @endif
                        <button onclick="window.print()" class="btn btn-primary-rent w-100 py-2">
                            <i class="bi bi-printer me-1"></i> Cetak Struk
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection