@extends('layouts.app')

@section('title', 'Buku Tabungan Saya - Bank Sampah Guyub Rukun')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm border border-light">
        <div>
            <span class="text-success fw-bold font-traditional">Buku Tabungan Digital Warga</span>
            <h2 class="text-success font-traditional mb-1 mt-1">{{ $warga->name }}</h2>
            <p class="text-muted mb-0"><i class="bi bi-card-text me-1"></i> NIK: <code>{{ $warga->nik }}</code> | <i class="bi bi-geo-alt me-1"></i> {{ $warga->address ?? 'Desa Sukamaju' }}</p>
        </div>
        <div class="mt-3 mt-lg-0">
            <a href="{{ route('warga.print-pdf') }}" class="btn btn-outline-success font-traditional"><i class="bi bi-file-pdf me-1"></i> Unduh Buku Tabungan (PDF)</a>
        </div>
    </div>
</div>

<!-- Stats / Cards -->
<div class="row mb-4 g-3">
    <!-- Balance Card -->
    <div class="col-lg-4 col-md-6">
        <div class="card-custom p-4 bg-success text-white d-flex align-items-center justify-content-between h-100 border-0 shadow">
            <div>
                <span class="text-white-50 small text-uppercase fw-bold">Saldo Tabungan Anda</span>
                <h2 class="display-5 fw-bold mb-0 font-traditional mt-1">Rp {{ number_format($stats['balance'], 0, ',', '.') }}</h2>
                <span class="small text-white-50">Tarik saldo tunai di pengelola Balai Desa</span>
            </div>
            <div class="bg-white p-3 rounded-circle fs-2 text-success d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                <i class="bi bi-wallet2"></i>
            </div>
        </div>
    </div>
    <!-- Deposited Trash Weight -->
    <div class="col-lg-4 col-md-6">
        <div class="card-custom p-4 bg-white d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small text-uppercase fw-bold">Total Sampah Disetor</span>
                <h2 class="display-5 fw-bold text-success mb-0 font-traditional mt-1">{{ number_format($stats['total_weight'], 1, ',', '.') }} <span class="fs-4 fw-normal">kg</span></h2>
                <span class="small text-muted">Kontribusi untuk kelestarian desa</span>
            </div>
            <div class="bg-success-subtle text-success p-3 rounded-circle fs-2">
                <i class="bi bi-recycle"></i>
            </div>
        </div>
    </div>
    <!-- Total Withdrawn -->
    <div class="col-lg-4 col-md-12">
        <div class="card-custom p-4 bg-white d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small text-uppercase fw-bold">Total Uang Dicairkan</span>
                <h2 class="display-5 fw-bold text-danger mb-0 font-traditional mt-1">Rp {{ number_format($stats['total_withdrawn'], 0, ',', '.') }}</h2>
                <span class="small text-muted">Total penarikan tunai yang berhasil dicatat</span>
            </div>
            <div class="bg-danger-subtle text-danger p-3 rounded-circle fs-2">
                <i class="bi bi-arrow-up-right-circle"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Riwayat Transaksi -->
    <div class="col-lg-8">
        <div class="card-custom bg-white p-4">
            <h4 class="text-success font-traditional mb-3 border-bottom pb-2"><i class="bi bi-clock-history me-1"></i> Catatan Buku Tabungan Sampah</h4>
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle small">
                    <thead class="table-success">
                        <tr>
                            <th>Tanggal</th>
                            <th>Tipe Transaksi</th>
                            <th>Detail Sampah (Berat)</th>
                            <th class="text-end">Jumlah Transaksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($t->date)->translatedFormat('d M Y') }}</td>
                                <td>
                                    @if($t->type === 'deposit')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-arrow-down-left-circle me-1"></i> Setor Sampah</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="bi bi-arrow-up-right-circle me-1"></i> Tarik Tunai</span>
                                    @endif
                                </td>
                                <td>
                                    @if($t->type === 'deposit')
                                        {{ $t->wasteCategory->name ?? '-' }} (<strong>{{ $t->weight }} kg</strong>)
                                    @else
                                        <span class="text-muted small">Penarikan Tunai</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold {{ $t->type === 'deposit' ? 'text-success' : 'text-danger' }}">
                                    {{ $t->type === 'deposit' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">Belum ada riwayat setoran atau penarikan saldo.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Harga Sampah Terupdate -->
    <div class="col-lg-4">
        <div class="card-custom bg-white p-4">
            <h4 class="text-success font-traditional mb-3 border-bottom pb-2"><i class="bi bi-tags me-1"></i> Harga Jual Sampah</h4>
            <ul class="list-group list-group-flush">
                @foreach($categories as $cat)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <div>
                            <span class="fw-bold">{{ $cat->name }}</span>
                        </div>
                        <span class="badge bg-success font-traditional fs-6">Rp {{ number_format($cat->price_per_kg, 0, ',', '.') }} / kg</span>
                    </li>
                @endforeach
            </ul>
            <div class="alert alert-info mt-3 p-2 small mb-0">
                <i class="bi bi-info-circle"></i> Harga dapat berubah sewaktu-waktu sesuai dengan ketetapan pengelola desa.
            </div>
        </div>
    </div>
</div>
@endsection
