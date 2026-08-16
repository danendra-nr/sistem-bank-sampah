@extends('layouts.app')

@section('title', 'Masuk Sistem - Bank Sampah Guyub Rukun')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-5">
        <div class="card-custom">
            <div class="card-header-custom p-4 text-center rounded-top-4">
                <i class="bi bi-shield-lock-fill text-success fs-2 mb-2 d-block"></i>
                <h3 class="mb-0 text-success font-traditional">Masuk Sistem</h3>
                <p class="text-muted small mb-0 mt-1">Gunakan akun terdaftar Anda untuk melihat tabungan sampah</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <!-- NIK / Email / Username Input -->
                    <div class="mb-3">
                        <label for="login_identifier" class="form-label font-traditional fw-bold">NIK atau Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-person-fill"></i></span>
                            <input type="text" 
                                   name="login_identifier" 
                                   id="login_identifier" 
                                   class="form-control border-start-0 @error('login_identifier') is-invalid @enderror" 
                                   placeholder="Contoh: 1234567890123456" 
                                   value="{{ old('login_identifier') }}" 
                                   required 
                                   autofocus>
                            @error('login_identifier')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-3">
                        <label for="password" class="form-label font-traditional fw-bold">Kata Sandi (Password)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light text-muted border-end-0"><i class="bi bi-key-fill"></i></span>
                            <input type="password" 
                                   name="password" 
                                   id="password" 
                                   class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                   placeholder="Masukkan kata sandi" 
                                   required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-4 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label class="form-check-label text-muted small" for="remember">Ingat Saya di Perangkat Ini</label>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-forest w-100 py-2.5 fw-bold fs-5">
                        Masuk Sekarang <i class="bi bi-arrow-right-short ms-1"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Panduan Login Warga -->
        <div class="card-custom border-success border-start border-4 bg-white mt-4 p-4">
            <h5 class="text-success font-traditional mb-3 d-flex align-items-center">
                <i class="bi bi-info-circle-fill me-2 fs-4"></i> Panduan Masuk untuk Warga
            </h5>
            <p class="text-muted small mb-2">
                Pendaftaran warga dilakukan secara langsung oleh <strong>Admin / Petugas Pengelola</strong>. Warga tidak perlu mendaftar mandiri.
            </p>
            <hr class="my-2 opacity-25">
            <p class="text-muted small mb-1">
                <strong>Format Masuk:</strong>
            </p>
            <ul class="text-muted small ps-3 mb-0">
                <li><strong>Username:</strong> Gunakan 16 digit Nomor Induk Kependudukan (NIK) Anda.</li>
                <li><strong>Password:</strong> Kombinasi dari <strong>nama depan (huruf kecil)</strong> dan <strong>tanggal lahir (DDMMYYYY)</strong>.</li>
            </ul>
            <div class="bg-light p-3 rounded border border-light-subtle mt-3">
                <p class="mb-0 text-dark small font-traditional">
                    <strong>Contoh Kasus:</strong><br>
                    Nama Warga: <strong>Budi Santoso</strong><br>
                    Tanggal Lahir: <strong>12 Mei 1994</strong> (12051994)<br>
                    Maka Password Anda adalah: <code class="text-success fw-bold">budi12051994</code>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
