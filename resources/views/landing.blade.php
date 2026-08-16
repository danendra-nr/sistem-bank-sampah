@extends('layouts.app')

@section('title', 'Selamat Datang - Bank Sampah Guyub Rukun')

@section('content')
<div class="row align-items-center mb-5 py-4">
    <div class="col-lg-6 mb-4 mb-lg-0">
        <span class="badge bg-success px-3 py-2 fs-6 mb-3 font-traditional">{{ $village['village_name'] }} Asri & Bersih</span>
        <h1 class="display-4 fw-bold text-success mb-3">{{ $village['village_slogan'] }}</h1>
        <p class="lead text-muted mb-4">
            Selamat datang di portal pelayanan <strong>Bank Sampah Guyub Rukun</strong>. Bersama-sama kita pilah sampah dari rumah, menabung untuk masa depan, dan menjaga kelestarian lingkungan {{ strtolower($village['village_name']) }} tercinta.
        </p>
        <div class="d-flex flex-wrap gap-3">
            @auth
                @if(Auth::user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-forest btn-lg">
                        <i class="bi bi-speedometer2 me-2"></i> Ke Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('warga.dashboard') }}" class="btn btn-forest btn-lg">
                        <i class="bi bi-wallet2 me-2"></i> Lihat Saldo Tabungan
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-forest btn-lg">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Mulai Menabung
                </a>
            @endauth
        </div>
    </div>
    <div class="col-lg-6 text-center">
        <!-- Village Motif & Illustration Card -->
        <div class="card-custom p-4 bg-white border-2 border-success position-relative overflow-hidden">
            <div class="position-absolute top-0 end-0 opacity-10 font-traditional" style="font-size: 15rem; transform: translate(30%, -20%); pointer-events: none;">🌱</div>
            <i class="bi bi-tree text-success display-1 mb-3"></i>
            <h3 class="font-traditional text-success mb-3">"Pilah Sampah, Tata Lingkungan, Unduh Kautaman"</h3>
            <p class="text-secondary italic font-traditional">
                "Mengumpulkan kebaikan dari hal-hal kecil yang terbuang, menyuburkan gotong royong warga desa."
            </p>
            <hr class="village-divider my-3">
            <div class="d-flex justify-content-around text-center mt-3">
                <div>
                    <h5 class="fw-bold text-success">Bersih</h5>
                    <span class="small text-muted">Lingkungan Asri</span>
                </div>
                <div class="border-start px-3">
                    <h5 class="fw-bold text-success">Berkah</h5>
                    <span class="small text-muted">Nilai Ekonomi</span>
                </div>
                <div class="border-start px-3">
                    <h5 class="fw-bold text-success">Rukun</h5>
                    <span class="small text-muted">Gotong Royong</span>
                </div>
            </div>
        </div>
    </div>
</div>

<hr class="my-5 opacity-25">

<!-- Harga Sampah Section -->
<div class="row mb-5">
    <div class="col-100 text-center mb-4">
        <h2 class="text-success mb-1">Daftar Harga Sampah Hari Ini</h2>
        <p class="text-muted">Harga tukar sampah per kilogram (kg) yang berlaku saat ini di Bank Sampah Guyub Rukun {{ $village['village_name'] }}</p>
    </div>

    <div class="row justify-content-center">
        @forelse($categories as $category)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card-custom text-center p-4 h-100 transition-all">
                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center fw-bold mb-3 font-traditional shadow-sm" style="width: 75px; height: 75px; font-size: 0.85rem; padding: 5px; text-align: center;">
                        {{ explode(' ', trim($category->name))[0] }}
                    </div>
                    <h4 class="font-traditional">{{ $category->name }}</h4>
                    <p class="text-muted mb-2">Estimasi per Kilogram</p>
                    <h3 class="text-success fw-bold">Rp {{ number_format($category->price_per_kg, 0, ',', '.') }}<span class="fs-6 text-secondary fw-normal"> / kg</span></h3>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-warning card-custom p-4 d-inline-block">
                    <i class="bi bi-exclamation-circle fs-3 d-block mb-2 text-warning"></i>
                    Belum ada kategori sampah dan harga yang didaftarkan oleh Admin.
                </div>
            </div>
        @endforelse
    </div>
</div>

<!-- Cara Kerja Section -->
<div class="bg-white p-5 rounded-4 shadow-sm border border-light mb-5">
    <div class="text-center mb-5">
        <h2 class="text-success font-traditional">Cara Kerja Menabung Sampah</h2>
        <p class="text-muted">4 Langkah mudah berpartisipasi menciptakan desa bersih dan berdaya secara ekonomi</p>
    </div>
    
    <div class="row g-4 text-center">
        <div class="col-md-3">
            <div class="p-3">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-family: var(--font-traditional);">1</div>
                <h5 class="font-traditional fw-bold">Pilah dari Rumah</h5>
                <p class="text-muted small">Pisahkan sampah organik dengan sampah non-organik (plastik, kertas, botol, dll).</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-family: var(--font-traditional);">2</div>
                <h5 class="font-traditional fw-bold">Setor ke Petugas</h5>
                <p class="text-muted small">Bawa sampah ke Balai RT atau Lokasi Bank Sampah pada hari penyetoran.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-family: var(--font-traditional);">3</div>
                <h5 class="font-traditional fw-bold">Timbang & Catat</h5>
                <p class="text-muted small">Petugas menimbang sampah dan langsung menginput nominal saldo ke akun NIK Anda.</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-3">
                <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; font-size: 1.5rem; font-family: var(--font-traditional);">4</div>
                <h5 class="font-traditional fw-bold">Tarik Saldo</h5>
                <p class="text-muted small">Saldo tabungan Anda dapat diambil secara tunai kapan saja melalui pengelola desa.</p>
            </div>
        </div>
    </div>
</div>
@endsection
