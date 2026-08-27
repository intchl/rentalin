@extends('layouts.app')

@section('title', 'Daftar Akun - Rentalin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <div class="text-center mb-4">
                    <h3 class="fw-bold text-dark mb-1">Registrasi Akun Baru</h3>
                    <p class="text-muted small">Lengkapi data diri dan nomor SIM Anda untuk menyewa armada kendaraan</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <!-- Nama Lengkap -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control py-2" placeholder="Nama lengkap Anda" value="{{ old('name') }}" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Alamat Email</label>
                            <input type="email" name="email" class="form-control py-2" placeholder="nama@email.com" value="{{ old('email') }}" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Password</label>
                            <input type="password" name="password" class="form-control py-2" placeholder="Minimal 6 karakter" required>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control py-2" placeholder="Ulangi password" required>
                        </div>

                        <!-- Nomor Telepon -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Nomor Telepon / WhatsApp</label>
                            <input type="text" name="phone_number" class="form-control py-2" placeholder="08xxxxxxxxxx" value="{{ old('phone_number') }}" required>
                        </div>

                        <!-- Nomor SIM -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small text-secondary">Nomor SIM A</label>
                            <input type="text" name="sim_number" class="form-control py-2" placeholder="Nomor Surat Izin Mengemudi" value="{{ old('sim_number') }}" required>
                        </div>

                        <!-- Alamat Domisili -->
                        <div class="col-12">
                            <label class="form-label fw-semibold small text-secondary">Alamat Domisili</label>
                            <textarea name="address" class="form-control py-2" rows="3" placeholder="Alamat lengkap sesuai identitas" required>{{ old('address') }}</textarea>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary-rent w-100 py-2">
                                <i class="bi bi-person-check-fill me-1"></i> Daftar Sekarang
                            </button>
                        </div>
                    </div>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <p class="small text-muted mb-0">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection