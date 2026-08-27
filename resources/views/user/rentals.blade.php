@extends('layouts.app')

@section('title', 'Sewa Saya - Rentalin')

@section('content')
<div class="container py-5 my-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">Riwayat & Daftar Sewa Mobil</h2>
            <p class="text-muted small mb-0">Pantau status penggunaan armada dan kelola pengembalian unit sewa Anda.</p>
        </div>
        <a href="{{ route('home') }}#armada" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Sewa Mobil Lain
        </a>
    </div>

    <!-- Alert Notifikasi / Error -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->has('return_error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first('return_error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Grid Kartu Sewa -->
    <div class="row g-4">
        @forelse($rentals as $rental)
            <div class="col-lg-6">
                <div class="card border rounded-4 p-4 shadow-sm h-100 bg-white">
                    <div class="row align-items-center g-3">
                        <div class="col-sm-5 text-center">
                            <div class="bg-light p-2 rounded-3" style="height: 120px;">
                                <img src="{{ asset('img/cars/' . $rental->car->image) }}" alt="{{ $rental->car->brand }} {{ $rental->car->model }}" class="img-fluid h-100 object-fit-contain">
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h5 class="fw-bold text-dark mb-0">{{ $rental->car->brand }} {{ $rental->car->model }}</h5>
                                    <span class="badge bg-light text-secondary border mt-1">
                                        <i class="bi bi-ticket-perforated me-1"></i> #RENT-{{ str_pad($rental->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>
                                </div>
                                @if($rental->status === 'active')
                                    <span class="badge bg-primary-subtle text-primary border">Sedang Disewa</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border">Selesai</span>
                                @endif
                            </div>

                            <div class="small text-muted mb-3">
                                <div><i class="bi bi-calendar-event text-primary me-1"></i> Mulai: <strong>{{ \Carbon\Carbon::parse($rental->start_date)->translatedFormat('d M Y, H:i') }} WIB</strong></div>
                                <div><i class="bi bi-calendar-check text-primary me-1"></i> Selesai: <strong>{{ \Carbon\Carbon::parse($rental->end_date)->translatedFormat('d M Y, H:i') }} WIB</strong></div>
                            </div>

                            <!-- Tombol Aksi: Kembalikan Unit vs Invoice -->
                            <div class="pt-2 border-top">
                                @if($rental->status === 'active')
                                    <button type="button" class="btn btn-primary-rent btn-sm w-100 btn-return-modal"
                                        data-bs-toggle="modal"
                                        data-bs-target="#returnModal"
                                        data-rental-id="{{ $rental->id }}"
                                        data-car="{{ $rental->car->brand }} {{ $rental->car->model }}"
                                        data-start-date="{{ $rental->start_date }}"
                                        data-rate="{{ $rental->car->rental_rate_per_day }}">
                                        <i class="bi bi-arrow-return-left me-1"></i> Kembalikan Unit
                                    </button>
                                @else
                                    <a href="{{ route('user.return.invoice', $rental->carReturn->id) }}" class="btn btn-outline-success btn-sm w-100">
                                        <i class="bi bi-receipt me-1"></i> Lihat Invoice
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="fs-1 text-muted mb-3"><i class="bi bi-car-front"></i></div>
                <h5 class="fw-bold text-dark">Belum Ada Mobil yang Disewa</h5>
                <p class="text-muted">Jelajahi armada kami dan temukan kendaraan yang sesuai untuk perjalanan Anda.</p>
                <a href="{{ route('home') }}#armada" class="btn btn-primary-rent btn-sm mt-2">Sewa Mobil Sekarang</a>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Form Pengembalian Mobil -->
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="returnModalLabel">
                    <i class="bi bi-shield-check text-primary me-2"></i>Verifikasi Pengembalian Mobil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('user.return.process') }}" method="POST">
                @csrf
                <input type="hidden" name="rental_id" id="modalRentalId">

                <div class="modal-body p-4">
                    <div class="alert alert-info border-0 rounded-3 small mb-4">
                        <i class="bi bi-info-circle-fill me-1"></i> Masukkan nomor plat mobil yang tertera pada unit fisik untuk konfirmasi pengembalian.
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Unit Mobil</label>
                            <input type="text" id="modalCarName" class="form-control bg-light" readonly>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Nomor Plat Mobil</label>
                            <input type="text" name="license_plate" id="modalInputPlate" class="form-control text-uppercase fw-bold text-primary" placeholder="CONTOH: B 1012 AYL" required autocomplete="off">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small text-secondary">Waktu Pengembalian Fisik (WIB)</label>
                            <div class="row g-2">
                                <div class="col-7">
                                    <input type="date" name="return_date" id="inputReturnDate" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-5">
                                    <select name="return_time" id="inputReturnTime" class="form-select" required>
                                        @for($h = 0; $h < 24; $h++)
                                            @php $timeVal = sprintf('%02d:00', $h); @endphp
                                            <option value="{{ $timeVal }}" {{ $h == (int)date('H') ? 'selected' : '' }}>{{ $timeVal }} WIB</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Rincian Kalkulasi Pembayaran Otomatis -->
                    <div class="card bg-light border-0 p-3 rounded-4 mt-4">
                        <h6 class="fw-bold text-dark small mb-3 border-bottom pb-2">
                            <i class="bi bi-calculator-fill text-primary me-1"></i> Estimasi Rincian Tagihan
                        </h6>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Total Durasi Pemakaian:</span>
                            <strong class="text-dark" id="calcDurationText">0 Jam</strong>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Sewa Pokok:</span>
                            <span class="text-dark" id="calcBaseFeeText">Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center small text-danger mb-1" id="calcExtraContainer" style="display: none !important;">
                            <div>
                                <span>Tambahan Waktu (<span id="calcExtraHoursText">0</span> Jam)</span>
                                <small class="text-muted d-block" style="font-size: 11px;">5% × tarif harian / jam</small>
                            </div>
                            <span class="fw-semibold" id="calcExtraFeeText">+ Rp 0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                            <span class="fw-bold text-dark">Total Biaya Akhir:</span>
                            <span class="fs-5 fw-bold text-primary" id="calcTotalFeeText">Rp 0</span>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-rent rounded-3" id="btnSubmitReturn">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let rentalStartDate = null;
        let carRatePerDay = 0;

        const modalRentalId = document.getElementById('modalRentalId');
        const modalCarName = document.getElementById('modalCarName');
        const modalInputPlate = document.getElementById('modalInputPlate');
        const inputReturnDate = document.getElementById('inputReturnDate');
        const inputReturnTime = document.getElementById('inputReturnTime');
        const btnSubmitReturn = document.getElementById('btnSubmitReturn');

        const calcDurationText = document.getElementById('calcDurationText');
        const calcBaseFeeText = document.getElementById('calcBaseFeeText');
        const calcExtraContainer = document.getElementById('calcExtraContainer');
        const calcExtraHoursText = document.getElementById('calcExtraHoursText');
        const calcExtraFeeText = document.getElementById('calcExtraFeeText');
        const calcTotalFeeText = document.getElementById('calcTotalFeeText');

        // Event saat tombol "Kembalikan Unit" ditekan
        document.querySelectorAll('.btn-return-modal').forEach(btn => {
            btn.addEventListener('click', function () {
                modalRentalId.value = this.dataset.rentalId;
                modalCarName.value = this.dataset.car;
                rentalStartDate = new Date(this.dataset.startDate.replace(' ', 'T'));
                carRatePerDay = parseFloat(this.dataset.rate);
                modalInputPlate.value = '';

                // Hitung kalkulasi awal
                calculateReturnBill();
            });
        });

        // Fungsi Kalkulasi Rincian Biaya Pengembalian
        function calculateReturnBill() {
            if (!rentalStartDate || !carRatePerDay) return;

            const rDate = inputReturnDate.value;
            const rTime = inputReturnTime.value;

            if (rDate && rTime) {
                const returnDateTime = new Date(`${rDate}T${rTime}:00`);

                if (returnDateTime < rentalStartDate) {
                    calcDurationText.innerText = 'Waktu tidak valid (kurang dari waktu mulai)';
                    calcBaseFeeText.innerText = 'Rp 0';
                    calcExtraContainer.style.setProperty('display', 'none', 'important');
                    calcTotalFeeText.innerText = 'Rp 0';
                    btnSubmitReturn.disabled = true;
                    return;
                }

                btnSubmitReturn.disabled = false;
                const diffMs = returnDateTime - rentalStartDate;
                let totalHours = Math.ceil(diffMs / (1000 * 60 * 60));
                if (totalHours <= 0) totalHours = 1;

                const hourlyExtraRate = carRatePerDay * 0.05; // 5% per jam
                let baseDays = 0;
                let extraHours = 0;
                let baseFee = 0;
                let extraFee = 0;
                let totalFee = 0;

                if (totalHours <= 24) {
                    baseDays = 1;
                    extraHours = 0;
                    baseFee = carRatePerDay;
                    extraFee = 0;
                    totalFee = baseFee;
                } else {
                    baseDays = Math.floor(totalHours / 24);
                    extraHours = totalHours % 24;

                    if (extraHours >= 20) {
                        baseDays += 1;
                        extraHours = 0;
                        baseFee = baseDays * carRatePerDay;
                        extraFee = 0;
                        totalFee = baseFee;
                    } else {
                        baseFee = baseDays * carRatePerDay;
                        extraFee = extraHours * hourlyExtraRate;
                        totalFee = baseFee + extraFee;
                    }
                }

                // Render teks rincian ke UI yang sudah diperbaiki
                calcDurationText.innerText = `${totalHours} Jam (${baseDays} Hari${extraHours > 0 ? ' + ' + extraHours + ' Jam' : ''})`;
                calcBaseFeeText.innerText = `Rp ${Number(baseFee).toLocaleString('id-ID')} (${baseDays} Hari)`;

                if (extraHours > 0) {
                    calcExtraContainer.style.setProperty('display', 'flex', 'important');
                    calcExtraHoursText.innerText = extraHours;
                    calcExtraFeeText.innerText = `+ Rp ${Number(extraFee).toLocaleString('id-ID')}`;
                } else {
                    calcExtraContainer.style.setProperty('display', 'none', 'important');
                }

                calcTotalFeeText.innerText = `Rp ${Number(totalFee).toLocaleString('id-ID')}`;
            }
        }

        inputReturnDate.addEventListener('change', calculateReturnBill);
        inputReturnTime.addEventListener('change', calculateReturnBill);
    });
</script>
@endpush
@endsection