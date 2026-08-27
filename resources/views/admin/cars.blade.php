@extends('layouts.admin')

@section('title', 'Kelola Mobil')
@section('header_title', 'Kelola Armada Mobil')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Card & Tombol Tambah -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold text-dark mb-1">Daftar Seluruh Unit Mobil</h5>
            <p class="text-muted small mb-0">Pantau ketersediaan, ubah tarif harian, dan kelola seluruh armada rental.</p>
        </div>
        <button type="button" class="btn btn-primary px-4 rounded-3 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCarModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mobil Baru
        </button>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filter & Search Bar -->
    <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-4">
        <form action="{{ route('admin.cars.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <!-- Pencarian Teks -->
                <div class="col-lg-4 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-light border-start-0" placeholder="Cari merek, model, atau plat..." value="{{ request('search') }}">
                    </div>
                </div>

                <!-- Filter Merek -->
                <div class="col-lg-3 col-md-6">
                    <select name="brand" class="form-select bg-light">
                        <option value="">Semua Merek</option>
                        @foreach($brands as $b)
                            <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Status Ketersediaan -->
                <div class="col-lg-3 col-md-6">
                    <select name="status" class="form-select bg-light">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Tersedia (Ready)</option>
                        <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Sedang Disewa</option>
                    </select>
                </div>

                <!-- Tombol Submit & Reset -->
                <div class="col-lg-2 col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-3">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>
                    @if(request()->hasAny(['search', 'brand', 'status']))
                        <a href="{{ route('admin.cars.index') }}" class="btn btn-outline-secondary rounded-3 px-3" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Data Mobil -->
    <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted text-uppercase">
                    <tr>
                        <th class="ps-4">Mobil</th>
                        <th>Plat Nomor</th>
                        <th>Tarif Sewa</th>
                        <th>Status Armada</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse($cars as $car)
                        @php
                            $isRented = $car->rentals->isNotEmpty();
                        @endphp
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="bg-light p-2 rounded-3 text-center" style="width: 65px; height: 50px;">
                                        <img src="{{ asset('img/cars/' . $car->image) }}" alt="{{ $car->brand }} {{ $car->model }}" class="img-fluid h-100 object-fit-contain">
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0">{{ $car->brand }} {{ $car->model }}</h6>
                                        <span class="text-muted small">{{ $car->brand }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">{{ $car->license_plate }}</span>
                            </td>
                            <td>
                                <strong class="text-primary">Rp {{ number_format($car->rental_rate_per_day, 0, ',', '.') }}</strong>
                                <span class="text-muted small">/hari</span>
                            </td>
                            <td>
                                @if($isRented)
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                        <i class="bi bi-clock-history me-1"></i> Sedang Disewa
                                    </span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-check-circle me-1"></i> Tersedia
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <!-- Tombol Edit -->
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-3 btn-edit-car"
                                        data-bs-toggle="modal"
                                        data-bs-target="#editCarModal"
                                        data-id="{{ $car->id }}"
                                        data-brand="{{ $car->brand }}"
                                        data-model="{{ $car->model }}"
                                        data-plate="{{ $car->license_plate }}"
                                        data-rate="{{ $car->rental_rate_per_day }}"
                                        data-action="{{ route('admin.cars.update', $car->id) }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>

                                    <!-- Tombol Hapus -->
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-3 btn-delete-car"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteCarModal"
                                        data-name="{{ $car->brand }} {{ $car->model }} ({{ $car->license_plate }})"
                                        data-action="{{ route('admin.cars.destroy', $car->id) }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-car-front fs-2 d-block mb-2"></i>
                                Belum ada unit mobil yang sesuai kriteria filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($cars->hasPages())
            <div class="p-3 border-top d-flex justify-content-end">
                {{ $cars->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Tambah Mobil Baru -->
<div class="modal fade" id="addCarModal" tabindex="-1" aria-labelledby="addCarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="addCarModalLabel">
                    <i class="bi bi-plus-circle text-primary me-2"></i>Tambah Armada Mobil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Merek Mobil</label>
                        <input type="text" name="brand" class="form-control" placeholder="Contoh: Toyota, Daihatsu, Honda" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Model / Tipe Mobil</label>
                        <input type="text" name="model" class="form-control" placeholder="Contoh: Avanza, Brio, Ayla, Fortuner" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Nomor Plat Mobil</label>
                        <input type="text" name="license_plate" class="form-control text-uppercase fw-bold" placeholder="Contoh: BM 1234 XY" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Tarif Sewa per Hari (Rp)</label>
                        <input type="number" name="rental_rate_per_day" class="form-control" placeholder="Contoh: 300000" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Foto Mobil (Opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted" style="font-size: 11px;">Jika dikosongkan, sistem akan otomatis memakai foto yang sudah ada untuk model ini.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Mobil</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Mobil -->
<div class="modal fade" id="editCarModal" tabindex="-1" aria-labelledby="editCarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-light border-0 py-3">
                <h5 class="modal-title fw-bold text-dark" id="editCarModalLabel">
                    <i class="bi bi-pencil-square text-primary me-2"></i>Edit Data Mobil
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editCarForm" action="" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Merek Mobil</label>
                        <input type="text" name="brand" id="editBrand" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Model / Tipe Mobil</label>
                        <input type="text" name="model" id="editModel" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Nomor Plat Mobil</label>
                        <input type="text" name="license_plate" id="editPlate" class="form-control text-uppercase fw-bold" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Tarif Sewa per Hari (Rp)</label>
                        <input type="number" name="rental_rate_per_day" id="editRate" class="form-control" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small text-secondary">Ganti Foto Mobil (Opsional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted" style="font-size: 11px;">Biarkan kosong jika tidak ingin mengganti foto saat ini.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0 py-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteCarModal" tabindex="-1" aria-labelledby="deleteCarModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden text-center p-4">
            <div class="modal-body p-0">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-danger-subtle text-danger mb-3" style="width: 70px; height: 70px;">
                    <i class="bi bi-trash3-fill fs-1"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Hapus Unit Mobil?</h5>
                <p class="text-muted small mb-4">
                    Anda yakin ingin menghapus <strong id="deleteCarName" class="text-dark"></strong> dari armada? Data yang dihapus tidak dapat dikembalikan.
                </p>
                <form id="deleteCarForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary w-100 rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger w-100 rounded-3">Hapus Mobil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Event Modal Edit
        const editForm = document.getElementById('editCarForm');
        const editBrand = document.getElementById('editBrand');
        const editModel = document.getElementById('editModel');
        const editPlate = document.getElementById('editPlate');
        const editRate = document.getElementById('editRate');

        document.querySelectorAll('.btn-edit-car').forEach(btn => {
            btn.addEventListener('click', function () {
                editForm.action = this.dataset.action;
                editBrand.value = this.dataset.brand;
                editModel.value = this.dataset.model;
                editPlate.value = this.dataset.plate;
                editRate.value = this.dataset.rate;
            });
        });

        // Event Modal Hapus
        const deleteForm = document.getElementById('deleteCarForm');
        const deleteCarName = document.getElementById('deleteCarName');

        document.querySelectorAll('.btn-delete-car').forEach(btn => {
            btn.addEventListener('click', function () {
                deleteForm.action = this.dataset.action;
                deleteCarName.innerText = this.dataset.name;
            });
        });
    });
</script>
@endpush
@endsection