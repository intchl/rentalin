@extends('layouts.app')

@section('title', 'Rentalin - Solusi Sewa Mobil Terpercaya di Indonesia')

@section('content')
<!-- Hero Section -->
<section class="hero-modern py-5" id="beranda" style="background: linear-gradient(180deg, #EFF6FF 0%, #F8FAFC 100%); margin-top: -30px;">
    <div class="container py-4">
        <div class="row align-items-center g-5">
            <!-- Left Text Content -->
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="fa-solid fa-shield-halved me-1"></i> Sewa Mobil Aman, Cepat & Terpercaya
                </span>
                <h1 class="display-5 fw-bold mb-3 text-dark">
                    Jelajahi Setiap Sudut Kota Bersama <span class="text-primary">Rentalin</span>
                </h1>
                <p class="text-muted fs-5 mb-4">
                    Pilihan mobil rental terlengkap di Indonesia mulai dari City Car ekonomis hingga Minibus rombongan. Unit terawat, harga transparan, dan proses lepas kunci tanpa ribet.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#armada" class="btn btn-primary-rent shadow-sm">
                        <i class="bi bi-grid-fill me-1"></i> Lihat Daftar Mobil
                    </a>
                    <a href="#alur-sewa" class="btn btn-outline-secondary px-4 py-2 fw-semibold rounded-3 text-decoration-none">
                        Pelajari Alur Sewa
                    </a>
                </div>

                <!-- Highlights Box -->
                <div class="d-flex align-items-center gap-4 mt-4 pt-3 border-top">
                    <div class="d-flex align-items-center gap-2">
                        <span class="fs-4 fw-bold text-primary">4.9/5</span>
                        <div class="small lh-sm text-muted">
                            <span class="text-warning">★★★★★</span><br>Kepuasan Pelanggan
                        </div>
                    </div>
                    <div class="vr"></div>
                    <div class="small text-muted lh-sm">
                        <strong class="text-dark d-block">100% Unit Higienis</strong>
                        Siap pakai & servis rutin berkala
                    </div>
                </div>
            </div>

            <!-- Right Visual Image -->
            <div class="col-lg-6 text-center" data-aos="fade-left">
                <img src="{{ asset('img/cars/hero-car.png') }}" 
                    alt="Mobil Rental Pajero Sport Rentalin" 
                    class="img-fluid" 
                    style="max-height: 420px; width: 100%; object-fit: contain; filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));">
            </div>
        </div>
    </div>
</section>

<!-- Fleet / Car Catalog Section -->
<section class="container py-5 my-4" id="armada" data-aos="fade-up">
    <!-- Judul Section -->
    <div class="text-center mb-4">
        <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-1 rounded-pill mb-2">Pilihan Armada</span>
        <h2 class="fw-bold">Armada Rental Mobil Terpopuler</h2>
        <p class="text-muted">Kendaraan yang terawat, bersih, dan siap menemani perjalanan keluarga, bisnis, maupun wisata.</p>
    </div>

    <!-- Filter Bar di Bawah Judul Armada -->
    <div class="card p-3 p-md-4 rounded-4 shadow-sm border bg-white mb-5">
        <form action="{{ route('home') }}#armada" method="GET">
            <div class="row g-3 align-items-end">
                <!-- Filter Merek -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-semibold small text-secondary">
                        <i class="bi bi-tag-fill text-primary me-1"></i> Merek Mobil
                    </label>
                    <select name="brand" class="form-select py-2">
                        <option value="">Semua Merek</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand }}" {{ request('brand') == $brand ? 'selected' : '' }}>{{ $brand }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Model / Nama Mobil -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-semibold small text-secondary">
                        <i class="bi bi-car-front-fill text-primary me-1"></i> Model / Tipe
                    </label>
                    <input type="text" name="model" class="form-control py-2" placeholder="Contoh: Brio, Pajero" value="{{ request('model') }}">
                </div>

                <!-- Filter Ketersediaan -->
                <div class="col-lg-3 col-md-6">
                    <label class="form-label fw-semibold small text-secondary">
                        <i class="bi bi-check-circle-fill text-primary me-1"></i> Ketersediaan Hari Ini
                    </label>
                    <select name="status" class="form-select py-2">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Ready Hari Ini</option>
                        <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Dipakai Hari Ini</option>
                    </select>
                </div>

                <!-- Tombol Filter & Reset -->
                <div class="col-lg-3 col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary-rent w-100 py-2">
                        <i class="bi bi-funnel-fill me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['brand', 'model', 'status']))
                        <a href="{{ route('home') }}#armada" class="btn btn-outline-secondary py-2 px-3" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Grid Data Mobil -->
    <div class="row g-4">
        @forelse($cars as $car)
            @php
                $sampleCar = \App\Models\Car::find($car->sample_id);
                $carImage = $sampleCar ? $sampleCar->image : 'hero-car.png';
            @endphp
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 border rounded-4 overflow-hidden shadow-sm">
                    <div class="bg-light p-3 text-center position-relative" style="height: 180px;">
                        <img src="{{ asset('img/cars/' . $carImage) }}" alt="{{ $car->brand }} {{ $car->model }}" class="img-fluid h-100 object-fit-contain">
                    </div>
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <!-- Judul & Badge Status Kontekstual Hari Ini -->
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <h5 class="fw-bold mb-0">{{ $car->brand }} {{ $car->model }}</h5>
                                <small class="text-muted">{{ $car->brand }}</small>
                            </div>
                            @if(isset($car->ready_today_units) && $car->ready_today_units > 0)
                                <span class="badge bg-success-subtle text-success border border-success-subtle">
                                    <i class="bi bi-check-circle me-1"></i> Ready Hari Ini
                                </span>
                            @else
                                <span class="badge bg-light text-secondary border">
                                    <i class="bi bi-clock-history me-1"></i> Dipakai Hari Ini
                                </span>
                            @endif
                        </div>
                        
                        <div class="d-flex flex-wrap gap-2 my-3">
                            <span class="badge bg-light text-secondary border"><i class="bi bi-car-front me-1"></i> Total {{ $car->total_units }} Unit</span>
                            <span class="badge bg-light text-secondary border"><i class="bi bi-shield-check me-1"></i> Asuransi</span>
                        </div>
                        
                        <hr class="my-2 opacity-25">
                        
                        <!-- Tarif Sewa & Tombol Aksi Booking -->
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                            <div>
                                <span class="text-muted small">Tarif Sewa</span>
                                <div class="fs-5 fw-bold text-primary">
                                    Rp {{ number_format($car->rental_rate_per_day, 0, ',', '.') }} <span class="fs-6 fw-normal text-muted">/hari</span>
                                </div>
                            </div>
                            
                            @guest
                                <a href="{{ route('login') }}" class="btn btn-sm btn-primary-rent px-3">Sewa</a>
                            @else
                                <button type="button" class="btn btn-sm btn-primary-rent px-3 btn-booking"
                                    data-bs-toggle="modal" 
                                    data-bs-target="#bookingModal"
                                    data-brand="{{ $car->brand }}"
                                    data-model="{{ $car->model }}"
                                    data-rate="{{ $car->rental_rate_per_day }}"
                                    data-image="{{ asset('img/cars/' . $carImage) }}">
                                    Sewa
                                </button>
                            @endguest
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="fs-1 text-muted mb-3"><i class="bi bi-car-front"></i></div>
                <h5 class="fw-bold text-dark">Tidak Ada Mobil yang Sesuai Filter</h5>
                <p class="text-muted">Silakan atur ulang kombinasi pilihan merek, model, atau status ketersediaan.</p>
                <a href="{{ route('home') }}#armada" class="btn btn-primary-rent btn-sm mt-2">Tampilkan Semua Armada</a>
            </div>
        @endforelse
    </div>
</section>

<!-- Features Section -->
<section class="container py-5" id="keunggulan" data-aos="fade-up">
    <div class="text-center mb-5">
        <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-1 rounded-pill mb-2">Keunggulan Kami</span>
        <h2 class="fw-bold">Mengapa Memilih Rentalin?</h2>
        <p class="text-muted">Memberikan jaminan kenyamanan perjalanan Anda dengan standar layanan terbaik di kelasnya.</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card p-4 h-100 border-0 shadow-sm rounded-4">
                <div class="fs-1 text-primary mb-3"><i class="bi bi-shield-check"></i></div>
                <h5 class="fw-bold">Unit Terawat & Bersih</h5>
                <p class="text-muted small mb-0">Setiap mobil melewati inspeksi berkala dan sanitasi interior sebelum diserahkan kepada penyewa.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 border-0 shadow-sm rounded-4">
                <div class="fs-1 text-primary mb-3"><i class="bi bi-currency-dollar"></i></div>
                <h5 class="fw-bold">Harga Transparan & Pas</h5>
                <p class="text-muted small mb-0">Tanpa biaya tersembunyi. Total kalkulasi tarif harian dihitung secara jelas dan terjangkau.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 h-100 border-0 shadow-sm rounded-4">
                <div class="fs-1 text-primary mb-3"><i class="bi bi-lightning-charge"></i></div>
                <h5 class="fw-bold">Proses Sewa Cepat</h5>
                <p class="text-muted small mb-0">Cukup gunakan data SIM dan identitas Anda untuk verifikasi instan pemesanan armada.</p>
            </div>
        </div>
    </div>
</section>

<!-- Step By Step Section -->
<section class="container py-5 my-3" id="alur-sewa" data-aos="fade-up">
    <div class="card p-4 p-lg-5 bg-white border-0 shadow-sm rounded-4">
        <div class="text-center mb-5">
            <span class="badge bg-primary-subtle text-primary fw-semibold px-3 py-1 rounded-pill mb-2">Mudah & Cepat</span>
            <h2 class="fw-bold">4 Langkah Mudah Menyewa Mobil</h2>
        </div>

        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white fs-4 mb-3 d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">1</div>
                <h6 class="fw-bold">Daftar Akun</h6>
                <p class="text-muted small">Lengkapi data diri seperti nama, no telp, dan no SIM.</p>
            </div>
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white fs-4 mb-3 d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">2</div>
                <h6 class="fw-bold">Pilih Mobil & Tanggal</h6>
                <p class="text-muted small">Tentukan mobil dan rentang hari sewa yang tersedia.</p>
            </div>
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white fs-4 mb-3 d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">3</div>
                <h6 class="fw-bold">Konfirmasi Pemesanan</h6>
                <p class="text-muted small">Sistem memverifikasi ketersediaan armada otomatis.</p>
            </div>
            <div class="col-md-3">
                <div class="badge rounded-circle bg-primary text-white fs-4 mb-3 d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">4</div>
                <h6 class="fw-bold">Selesai & Pengembalian</h6>
                <p class="text-muted small">Kembalikan unit dan kalkulasi biaya akhir secara instan.</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="fa-solid fa-car-side text-primary fs-3"></i>
                    <h4 class="fw-bold m-0 text-white">Rentalin.</h4>
                </div>
                <p class="text-secondary small">
                    Platform persewaan mobil modern dan terpercaya di Indonesia. Menyediakan berbagai tipe kendaraan harian dengan harga transparan.
                </p>
            </div>
            <div class="col-lg-3 col-6">
                <h6 class="fw-bold mb-3 text-white">Navigasi</h6>
                <ul class="list-unstyled small d-flex flex-column gap-2 text-secondary">
                    <li><a href="#beranda" class="text-secondary text-decoration-none">Beranda</a></li>
                    <li><a href="#armada" class="text-secondary text-decoration-none">Armada Mobil</a></li>
                    <li><a href="#keunggulan" class="text-secondary text-decoration-none">Keunggulan</a></li>
                    <li><a href="#alur-sewa" class="text-secondary text-decoration-none">Cara Sewa</a></li>
                </ul>
            </div>
            <div class="col-lg-4 col-6">
                <h6 class="fw-bold mb-3 text-white">Kontak Kami</h6>
                <ul class="list-unstyled text-secondary small d-flex flex-column gap-2">
                    <li><i class="bi bi-envelope text-primary me-2"></i> support@rentalin.id</li>
                    <li><i class="bi bi-telephone text-primary me-2"></i> +62 812-3456-7890</li>
                    <li><i class="bi bi-geo-alt text-primary me-2"></i> Jakarta, Indonesia</li>
                </ul>
            </div>
        </div>
        <hr class="my-4 border-secondary opacity-25">
        <div class="text-center text-secondary small">
            © 2026 Rentalin Indonesia. All rights reserved.
        </div>
    </div>
</footer>

<!-- Modal Pop-up Booking Sewa Mobil -->
<div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="bookingModalLabel">
                    <i class="bi bi-calendar-check text-primary me-2"></i>Konfirmasi Sewa Mobil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('rentals.store') }}" method="POST">
                @csrf
                <input type="hidden" name="brand" id="modalCarBrand">
                <input type="hidden" name="model" id="modalCarModel">

                <!-- Hidden Input untuk Nilai Datetime Gabungan yang Dikirim ke Controller -->
                <input type="hidden" name="start_date" id="modalStartDate">
                <input type="hidden" name="end_date" id="modalEndDate">

                <div class="modal-body p-4">
                    <div class="row g-4">
                        <!-- Kolom Kiri: Detail Mobil -->
                        <div class="col-md-5 text-center border-end">
                            <div class="bg-light p-3 rounded-4 mb-3" style="height: 140px;">
                                <img id="modalCarImage" src="" alt="Unit Mobil" class="img-fluid h-100 object-fit-contain">
                            </div>
                            <h5 class="fw-bold mb-0 text-dark" id="modalCarTitle">-</h5>
                            <span class="badge bg-light text-secondary border mt-2">Pilihan Tipe Unit</span>
                            <div class="mt-3">
                                <small class="text-muted d-block">Tarif Sewa Harian</small>
                                <span class="fs-5 fw-bold text-primary" id="modalCarRateText">Rp 0</span>
                                <span class="small text-muted">/hari</span>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Form Input Tanggal & Pilihan Jam 24 Jam -->
                        <div class="col-md-7">
                            <!-- Waktu Mulai Sewa -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Waktu Mulai Sewa (WIB)</label>
                                <div class="row g-2">
                                    <div class="col-7">
                                        <input type="date" id="inputStartDate" class="form-control" min="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-5">
                                        <select id="inputStartTime" class="form-select" required>
                                            @for($h = 0; $h < 24; $h++)
                                                @php $timeVal = sprintf('%02d:00', $h); @endphp
                                                <option value="{{ $timeVal }}" {{ $h == 10 ? 'selected' : '' }}>{{ $timeVal }} WIB</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Waktu Selesai Sewa -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold small text-secondary">Waktu Selesai Sewa (WIB)</label>
                                <div class="row g-2">
                                    <div class="col-7">
                                        <input type="date" id="inputEndDate" class="form-control" min="{{ date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-5">
                                        <select id="inputEndTime" class="form-select" required>
                                            @for($h = 0; $h < 24; $h++)
                                                @php $timeVal = sprintf('%02d:00', $h); @endphp
                                                <option value="{{ $timeVal }}" {{ $h == 10 ? 'selected' : '' }}>{{ $timeVal }} WIB</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Kalkulasi Estimasi -->
                            <div class="card bg-light border-0 p-3 rounded-3 mt-4">
                                <div class="d-flex justify-content-between small text-muted mb-1">
                                    <span>Durasi Sewa:</span>
                                    <strong class="text-dark" id="modalTotalDays">0 Hari</strong>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                    <span class="fw-semibold text-dark">Estimasi Total Biaya:</span>
                                    <span class="fs-5 fw-bold text-primary" id="modalTotalFee">Rp 0</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-rent" id="btnSubmitBooking" disabled>
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi & Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pop-up Notifikasi Error Ketersediaan -->
@if($errors->has('booking_error'))
<div class="modal fade" id="bookingErrorModal" tabindex="-1" aria-labelledby="bookingErrorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden text-center p-4">
            <div class="modal-body p-0">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-calendar-x fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Unit Tidak Tersedia</h5>
                <p class="text-muted small mb-4">
                    {{ $errors->first('booking_error') }}
                </p>
                <div class="d-grid gap-2">
                    <button type="button" class="btn btn-primary-rent rounded-3" data-bs-dismiss="modal">
                        Pilih Tanggal / Unit Lain
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let currentRate = 0;
        const modalCarBrand = document.getElementById('modalCarBrand');
        const modalCarModel = document.getElementById('modalCarModel');
        const modalCarTitle = document.getElementById('modalCarTitle');
        const modalCarRateText = document.getElementById('modalCarRateText');
        const modalCarImage = document.getElementById('modalCarImage');
        
        const inputStartDate = document.getElementById('inputStartDate');
        const inputStartTime = document.getElementById('inputStartTime');
        const inputEndDate = document.getElementById('inputEndDate');
        const inputEndTime = document.getElementById('inputEndTime');
        
        const modalStartDate = document.getElementById('modalStartDate');
        const modalEndDate = document.getElementById('modalEndDate');
        const modalTotalDays = document.getElementById('modalTotalDays');
        const modalTotalFee = document.getElementById('modalTotalFee');
        const btnSubmitBooking = document.getElementById('btnSubmitBooking');

        // Tangkap klik tombol Sewa untuk mengisi data modal booking
        document.querySelectorAll('.btn-booking').forEach(btn => {
            btn.addEventListener('click', function () {
                modalCarBrand.value = this.dataset.brand;
                modalCarModel.value = this.dataset.model;
                modalCarTitle.innerText = this.dataset.brand + ' ' + this.dataset.model;
                currentRate = parseFloat(this.dataset.rate);
                modalCarRateText.innerText = 'Rp ' + Number(currentRate).toLocaleString('id-ID');
                modalCarImage.src = this.dataset.image;

                // Reset input form
                inputStartDate.value = '';
                inputEndDate.value = '';
                modalStartDate.value = '';
                modalEndDate.value = '';
                modalTotalDays.innerText = '0 Hari';
                modalTotalFee.innerText = 'Rp 0';
                btnSubmitBooking.disabled = true;
            });
        });

        // Hitung estimasi durasi dan biaya sewa 24 jam + overtime 10%/jam
        function calculateEstimate() {
            const sDate = inputStartDate.value;
            const sTime = inputStartTime.value;
            const eDate = inputEndDate.value;
            const eTime = inputEndTime.value;

            if (sDate && sTime && eDate && eTime) {
                const startDateTimeStr = `${sDate} ${sTime}:00`;
                const endDateTimeStr = `${eDate} ${eTime}:00`;

                const start = new Date(startDateTimeStr.replace(' ', 'T'));
                const end = new Date(endDateTimeStr.replace(' ', 'T'));

                modalStartDate.value = startDateTimeStr;
                modalEndDate.value = endDateTimeStr;

                if (end > start) {
                    const diffHours = Math.ceil((end - start) / (1000 * 60 * 60));
                    const hourlyExtraRate = currentRate * 0.05; // 5% per jam
                    let fullDays = 0;
                    let extraHours = 0;
                    let totalCost = 0;

                    if (diffHours <= 24) {
                        fullDays = 1;
                        extraHours = 0;
                        totalCost = currentRate;
                    } else {
                        fullDays = Math.floor(diffHours / 24);
                        extraHours = diffHours % 24;

                        if (extraHours >= 20) {
                            fullDays += 1;
                            extraHours = 0;
                            totalCost = fullDays * currentRate;
                        } else {
                            totalCost = (fullDays * currentRate) + (extraHours * hourlyExtraRate);
                        }
                    }

                    let durationText = fullDays + ' Hari';
                    if (extraHours > 0) {
                        durationText += ' + ' + extraHours + ' Jam (' + Math.round(diffHours) + ' Jam)';
                    } else {
                        durationText += ' (' + Math.round(diffHours) + ' Jam)';
                    }

                    modalTotalDays.innerText = durationText;
                    modalTotalFee.innerText = 'Rp ' + Number(totalCost).toLocaleString('id-ID');
                    btnSubmitBooking.disabled = false;
                    return;
                }
            }
            modalTotalDays.innerText = '0 Hari';
            modalTotalFee.innerText = 'Rp 0';
            btnSubmitBooking.disabled = true;
        }

        inputStartDate.addEventListener('change', function () {
            inputEndDate.min = this.value;
            calculateEstimate();
        });
        inputStartTime.addEventListener('change', calculateEstimate);
        inputEndDate.addEventListener('change', calculateEstimate);
        inputEndTime.addEventListener('change', calculateEstimate);

        // Buka otomatis pop-up error jika validasi ketersediaan gagal
        @if($errors->has('booking_error'))
            const errorModalEl = document.getElementById('bookingErrorModal');
            if (errorModalEl) {
                const errorModal = new bootstrap.Modal(errorModalEl);
                errorModal.show();
            }
        @endif
    });
</script>
@endpush
@endsection