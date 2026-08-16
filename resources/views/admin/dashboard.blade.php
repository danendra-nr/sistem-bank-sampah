@extends('layouts.app')

@section('title', 'Dashboard Pengelola - Bank Sampah Guyub Rukun')

@section('content')
<div class="row mb-4">
    <div class="col-12 d-flex flex-wrap justify-content-between align-items-center bg-white p-4 rounded-4 shadow-sm border">
        <div>
            <h2 class="text-success font-traditional mb-1">Dashboard Pengelola Bank Sampah</h2>
            <p class="text-muted mb-0">Selamat datang, Anda login sebagai Admin Pengelola Desa.</p>
        </div>
        <div class="mt-3 mt-lg-0">
            <span class="badge bg-success font-traditional px-3 py-2 fs-6"><i class="bi bi-clock-history me-1"></i> Hari ini: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="row mb-4 g-3">
    <!-- Stat 1 -->
    <div class="col-md-4">
        <div class="card-custom p-4 bg-white d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small text-uppercase fw-bold">Total Warga Menabung</span>
                <h2 class="display-5 fw-bold text-success mb-0 font-traditional mt-1" id="stat-total-warga">{{ number_format($stats['total_warga'], 0, ',', '.') }}</h2>
            </div>
            <div class="bg-success-subtle text-success p-3 rounded-circle fs-2">
                <i class="bi bi-people-fill"></i>
            </div>
        </div>
    </div>
    <!-- Stat 2 -->
    <div class="col-md-4">
        <div class="card-custom p-4 bg-white d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small text-uppercase fw-bold">Total Saldo Terhimpun</span>
                <h2 class="display-5 fw-bold text-success mb-0 font-traditional mt-1" id="stat-total-saldo">Rp {{ number_format($stats['total_saldo'], 0, ',', '.') }}</h2>
            </div>
            <div class="bg-warning-subtle text-warning-emphasis p-3 rounded-circle fs-2">
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>
    </div>
    <!-- Stat 3 -->
    <div class="col-md-4">
        <div class="card-custom p-4 bg-white d-flex align-items-center justify-content-between h-100">
            <div>
                <span class="text-muted small text-uppercase fw-bold">Total Sampah Terkumpul</span>
                <h2 class="display-5 fw-bold text-success mb-0 font-traditional mt-1" id="stat-total-sampah">{{ number_format($stats['total_sampah'], 1, ',', '.') }} <span class="fs-4 fw-normal">kg</span></h2>
            </div>
            <div class="bg-info-subtle text-info p-3 rounded-circle fs-2">
                <i class="bi bi-recycle"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Operations Tab -->
<div class="card-custom bg-white">
    <div class="card-header-custom p-0 rounded-top-4">
        <ul class="nav nav-tabs border-0" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active py-3 px-4 font-traditional border-0 rounded-top-4 text-success" id="transaksi-tab" data-bs-toggle="tab" data-bs-target="#transaksi" type="button" role="tab" aria-controls="transaksi" aria-selected="true">
                    <i class="bi bi-cash-stack me-2"></i>Catat Transaksi
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 font-traditional border-0 text-success" id="warga-tab" data-bs-toggle="tab" data-bs-target="#warga" type="button" role="tab" aria-controls="warga" aria-selected="false">
                    <i class="bi bi-person-lines-fill me-2"></i>Kelola Warga
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 font-traditional border-0 text-success" id="harga-tab" data-bs-toggle="tab" data-bs-target="#harga" type="button" role="tab" aria-controls="harga" aria-selected="false">
                    <i class="bi bi-tags me-2"></i>Kelola Harga Sampah
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 font-traditional border-0 text-success" id="riwayat-tab" data-bs-toggle="tab" data-bs-target="#riwayat" type="button" role="tab" aria-controls="riwayat" aria-selected="false">
                    <i class="bi bi-journal-text me-2"></i>Riwayat Transaksi
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link py-3 px-4 font-traditional border-0 text-success" id="informasi-tab" data-bs-toggle="tab" data-bs-target="#informasi" type="button" role="tab" aria-controls="informasi" aria-selected="false">
                    <i class="bi bi-info-circle me-2"></i>Informasi Desa
                </button>
            </li>
        </ul>
    </div>
    
    <div class="card-body p-4">
        <div class="tab-content" id="adminTabsContent">
            
            <!-- TAB 1: CATAT TRANSAKSI -->
            <div class="tab-pane fade show active" id="transaksi" role="tabpanel" aria-labelledby="transaksi-tab">
                <div class="row g-4">
                    <!-- Form Setor Sampah -->
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light-subtle h-100">
                            <h4 class="text-success font-traditional mb-3 border-bottom pb-2"><i class="bi bi-plus-circle me-1"></i> Catat Setor Sampah</h4>
                            <form id="form-deposit">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Pilih Warga / Nasabah</label>
                                    <select name="user_id" id="deposit-user-select" class="form-select warga-select-input" required>
                                        <option value="">-- Pilih Nasabah --</option>
                                        @foreach($wargaList as $w)
                                            <option value="{{ $w->id }}" data-balance="{{ $w->balance }}">{{ $w->name }} (NIK: {{ $w->nik }}) - Saldo: Rp {{ number_format($w->balance, 0, ',', '.') }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Kategori Sampah</label>
                                    <select name="waste_category_id" id="deposit-waste-select" class="form-select" required>
                                        <option value="">-- Pilih Sampah --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" id="waste-opt-{{ $cat->id }}">{{ $cat->name }} (Rp {{ number_format($cat->price_per_kg, 0, ',', '.') }}/kg)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Berat (kg)</label>
                                    <input type="number" step="0.01" name="weight" class="form-control" placeholder="Contoh: 2.5" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Catatan Tambahan (Opsional)</label>
                                    <input type="text" name="notes" class="form-control" placeholder="E.g. Botol PET Bersih">
                                </div>
                                <button type="submit" class="btn btn-forest w-100"><i class="bi bi-save me-1"></i> Simpan Setoran</button>
                            </form>
                        </div>
                    </div>

                    <!-- Form Tarik Saldo -->
                    <div class="col-md-6">
                        <div class="p-3 border rounded-3 bg-light-subtle h-100">
                            <h4 class="text-warning font-traditional mb-3 border-bottom pb-2"><i class="bi bi-dash-circle me-1"></i> Catat Penarikan Uang</h4>
                            <form id="form-withdrawal">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Pilih Warga / Nasabah</label>
                                    <select name="user_id" id="withdrawal-user-select" class="form-select warga-select-input" required>
                                        <option value="">-- Pilih Nasabah --</option>
                                        @foreach($wargaList as $w)
                                            <option value="{{ $w->id }}" data-balance="{{ $w->balance }}">{{ $w->name }} (Saldo: Rp {{ number_format($w->balance, 0, ',', '.') }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nominal Tarik (Rp)</label>
                                    <input type="number" name="amount" class="form-control" placeholder="Contoh: 10000" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Keperluan / Keterangan (Opsional)</label>
                                    <input type="text" name="notes" class="form-control" placeholder="E.g. Tarik Tunai Mandiri">
                                </div>
                                <button type="submit" class="btn btn-earth w-100"><i class="bi bi-cash me-1"></i> Proses Penarikan</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: KELOLA WARGA -->
            <div class="tab-pane fade" id="warga" role="tabpanel" aria-labelledby="warga-tab">
                <div class="row g-4">
                    <!-- Form Registrasi Warga Baru -->
                    <div class="col-lg-4">
                        <div class="p-3 border rounded bg-light-subtle">
                            <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-person-plus-fill me-1"></i> Warga Baru</h4>
                            <form id="form-warga-store">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="Nama Lengkap Warga" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">NIK (16 Digit)</label>
                                    <input type="text" name="nik" class="form-control form-control-sm" placeholder="Nomor Induk Kependudukan" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Tanggal Lahir (Untuk Password)</label>
                                    <input type="date" name="birth_date" class="form-control form-control-sm" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">No. HP (WhatsApp)</label>
                                    <input type="text" name="phone" class="form-control form-control-sm" placeholder="Contoh: 0812...">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Alamat Rumah (RT/RW)</label>
                                    <textarea name="address" rows="2" class="form-control form-control-sm" placeholder="Alamat lengkap warga"></textarea>
                                </div>
                                <button type="submit" class="btn btn-forest btn-sm w-100"><i class="bi bi-person-check me-1"></i> Daftarkan Warga</button>
                            </form>
                            <div class="alert alert-info mt-3 p-2 small mb-0">
                                <i class="bi bi-info-circle"></i> Password default warga adalah: <code>nama_depan + tgl_lahir (DDMMYYYY)</code>.
                            </div>
                        </div>
                    </div>

                    <!-- Daftar Warga -->
                    <div class="col-lg-8">
                        <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-people me-1"></i> Data Warga Terdaftar</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle small">
                                <thead class="table-success">
                                    <tr>
                                        <th>Nama Warga</th>
                                        <th>NIK</th>
                                        <th>No. HP</th>
                                        <th>Alamat</th>
                                        <th class="text-end">Saldo</th>
                                        <th class="text-center" style="width: 110px;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="warga-table-body">
                                    @forelse($wargaList as $w)
                                        <tr id="warga-row-{{ $w->id }}">
                                            <td class="warga-name-cell"><strong>{{ $w->name }}</strong></td>
                                            <td class="warga-nik-cell"><code>{{ $w->nik }}</code></td>
                                            <td class="warga-phone-cell">{{ $w->phone ?? '-' }}</td>
                                            <td class="warga-address-cell">{{ $w->address ?? '-' }}</td>
                                            <td class="warga-balance-cell text-end fw-bold text-success">Rp {{ number_format($w->balance, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <div class="d-flex gap-1 justify-content-center">
                                                    <!-- Trigger Edit Modal -->
                                                    <button type="button" class="btn btn-outline-success btn-sm px-2 py-0.5" data-bs-toggle="modal" data-bs-target="#editWargaModal{{ $w->id }}">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>
                                                    
                                                    <!-- Delete Button -->
                                                    <button type="button" onclick="deleteWargaAJAX({{ $w->id }}, '{{ $w->name }}')" class="btn btn-outline-danger btn-sm px-2 py-0.5"><i class="bi bi-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr id="warga-empty-row">
                                            <td colspan="6" class="text-center text-muted">Belum ada warga yang terdaftar.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 3: KELOLA HARGA SAMPAH -->
            <div class="tab-pane fade" id="harga" role="tabpanel" aria-labelledby="harga-tab">
                <div class="row g-4">
                    <!-- Form Tambah Kategori -->
                    <div class="col-md-4">
                        <div class="p-3 border rounded bg-light-subtle">
                            <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-plus-circle me-1"></i> Tambah Kategori</h4>
                            <form id="form-waste-store">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Kategori Sampah</label>
                                    <input type="text" name="name" class="form-control form-control-sm" placeholder="E.g. Tembaga / Plastik Lembaran" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Harga Beli per Kilogram (Rp)</label>
                                    <input type="number" name="price_per_kg" class="form-control form-control-sm" placeholder="Contoh: 4000" required>
                                </div>
                                <button type="submit" class="btn btn-forest btn-sm w-100"><i class="bi bi-check-circle me-1"></i> Simpan Kategori</button>
                            </form>
                        </div>
                    </div>

                    <!-- List & Edit Harga Kategori -->
                    <div class="col-md-8">
                        <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-tags me-1"></i> Daftar Harga Kategori</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle small">
                                <thead class="table-success">
                                    <tr>
                                        <th>Nama Kategori</th>
                                        <th>Harga Sekarang</th>
                                        <th style="width: 320px;">Aksi Perubahan</th>
                                    </tr>
                                </thead>
                                <tbody id="waste-table-body">
                                    @forelse($categories as $cat)
                                        <tr id="waste-row-{{ $cat->id }}">
                                            <td><strong>{{ $cat->name }}</strong></td>
                                            <td class="fw-bold text-success"><span id="price-display-{{ $cat->id }}">Rp {{ number_format($cat->price_per_kg, 0, ',', '.') }}</span> / kg</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <input type="number" id="price-input-{{ $cat->id }}" class="form-control form-control-sm" style="width: 110px;" value="{{ (int)$cat->price_per_kg }}" required>
                                                    <button type="button" onclick="updatePriceAJAX({{ $cat->id }})" class="btn btn-outline-success btn-sm font-traditional"><i class="bi bi-arrow-repeat"></i> Perbarui</button>
                                                    <button type="button" onclick="deleteCategoryAJAX({{ $cat->id }}, '{{ $cat->name }}')" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr id="waste-empty-row">
                                            <td colspan="3" class="text-center text-muted">Belum ada kategori sampah yang ditambahkan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 4: RIWAYAT TRANSAKSI -->
            <div class="tab-pane fade" id="riwayat" role="tabpanel" aria-labelledby="riwayat-tab">
                <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-clock-history me-1"></i> Riwayat Semua Transaksi</h4>
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle small">
                        <thead class="table-success">
                            <tr>
                                <th>Tanggal</th>
                                <th>Nama Warga</th>
                                <th>Tipe</th>
                                <th>Sampah (Kategori)</th>
                                <th>Berat (kg)</th>
                                <th>Nominal</th>
                                <th>Keterangan</th>
                                <th class="text-center" style="width: 150px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transaction-table-body">
                            @forelse($transactions as $t)
                                <tr id="transaction-row-{{ $t->id }}">
                                    <td>{{ \Carbon\Carbon::parse($t->date)->translatedFormat('d M Y') }}</td>
                                    <td><strong class="transaction-user-name-cell">{{ $t->user->name }}</strong></td>
                                    <td>
                                        @if($t->type === 'deposit')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-arrow-down-left-circle me-1"></i> Setor</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="bi bi-arrow-up-right-circle me-1"></i> Tarik</span>
                                        @endif
                                    </td>
                                    <td>{{ $t->wasteCategory->name ?? '-' }}</td>
                                    <td>{{ $t->weight ? $t->weight . ' kg' : '-' }}</td>
                                    <td class="fw-bold {{ $t->type === 'deposit' ? 'text-success' : 'text-danger' }}">
                                        {{ $t->type === 'deposit' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                                    </td>
                                    <td><span class="text-muted small">{{ $t->notes ?? '-' }}</span></td>
                                    <td class="text-center">
                                        <button type="button" onclick="deleteTransactionAJAX({{ $t->id }}, '{{ $t->user->name }}')" class="btn btn-outline-danger btn-sm py-0.5 px-2 font-traditional"><i class="bi bi-arrow-counterclockwise"></i> Rollback</button>
                                    </td>
                                </tr>
                            @empty
                                <tr id="transaction-empty-row">
                                    <td colspan="8" class="text-center text-muted">Belum ada transaksi terdaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB 5: KELOLA INFORMASI & PROFIL -->
            <div class="tab-pane fade" id="informasi" role="tabpanel" aria-labelledby="informasi-tab">
                <div class="row g-4">
                    <!-- Form Informasi Desa -->
                    <div class="col-md-6">
                        <div class="p-4 border rounded bg-light-subtle card-custom">
                            <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-pencil-square me-1"></i> Edit Informasi Desa</h4>
                            <form id="form-village-settings">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Nama Desa</label>
                                        <input type="text" name="village_name" class="form-control" value="{{ $settings['village_name'] }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Kecamatan/Kabupaten</label>
                                        <input type="text" name="village_district" class="form-control" value="{{ $settings['village_district'] }}" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Slogan Desa</label>
                                        <input type="text" name="village_slogan" class="form-control" value="{{ $settings['village_slogan'] }}" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-bold small">Alamat Lengkap Kantor Desa/Balai</label>
                                        <textarea name="village_address" rows="2" class="form-control" required>{{ $settings['village_address'] }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">Email Desa</label>
                                        <input type="email" name="village_email" class="form-control" value="{{ $settings['village_email'] }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold small">No. Telepon Desa/WA</label>
                                        <input type="text" name="village_phone" class="form-control" value="{{ $settings['village_phone'] }}" required>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-forest w-100 mt-4"><i class="bi bi-save me-1"></i> Simpan Informasi Desa</button>
                            </form>
                        </div>
                    </div>

                    <!-- Form Profil Pengelola / Admin -->
                    <div class="col-md-6">
                        <div class="p-4 border rounded bg-light-subtle card-custom">
                            <h4 class="text-success font-traditional mb-3 pb-2 border-bottom"><i class="bi bi-person-circle me-1"></i> Profil Pengelola</h4>
                            <form id="form-admin-profile">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Nama Pengelola</label>
                                    <input type="text" name="name" class="form-control" value="{{ Auth::user()->name }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Email Login</label>
                                    <input type="email" name="email" class="form-control" value="{{ Auth::user()->email }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Password Baru (Kosongkan jika tidak diubah)</label>
                                    <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold small">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                                </div>
                                <button type="submit" class="btn btn-forest w-100 mt-4"><i class="bi bi-person-check me-1"></i> Perbarui Profil</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Modal Container for edit modals (dynamic addition) -->
<div id="warga-modals-container">
    @foreach($wargaList as $w)
        <div class="modal fade" id="editWargaModal{{ $w->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content card-custom">
                    <div class="modal-header card-header-custom rounded-top-4">
                        <h5 class="modal-title font-traditional">Ubah Data Warga</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form class="form-warga-update" data-id="{{ $w->id }}">
                        @csrf
                        <div class="modal-body text-start">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control" value="{{ $w->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">NIK (16 Digit)</label>
                                <input type="text" name="nik" class="form-control" value="{{ $w->nik }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Tanggal Lahir</label>
                                <input type="date" name="birth_date" class="form-control" value="{{ $w->birth_date }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">No. HP (WhatsApp)</label>
                                <input type="text" name="phone" class="form-control" value="{{ $w->phone }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Alamat Rumah (RT/RW)</label>
                                <textarea name="address" rows="2" class="form-control">{{ $w->address }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-forest btn-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@section('scripts')
<script>
    // Utility function to format numbers as Indonesian Rupiah values
    function formatRupiah(amount) {
        return new Intl.NumberFormat('id-ID', { minimumFractionDigits: 0 }).format(amount);
    }

    // Helper to update balance widgets & select lists
    function updateWargaBalanceUI(userId, newBalanceRaw) {
        // Find select options
        const selectOptions = document.querySelectorAll(`.warga-select-input option[value="${userId}"]`);
        selectOptions.forEach(opt => {
            const name = opt.text.split('(')[0].trim();
            const nikMatch = opt.text.match(/NIK:\s*(\d+)/);
            const nik = nikMatch ? nikMatch[1] : '';
            opt.setAttribute('data-balance', newBalanceRaw);
            if (nik) {
                opt.text = `${name} (NIK: ${nik}) - Saldo: Rp ${formatRupiah(newBalanceRaw)}`;
            } else {
                opt.text = `${name} (Saldo: Rp ${formatRupiah(newBalanceRaw)})`;
            }
        });
    }

    // Helper to add/remove options from select elements
    function addWargaOption(user) {
        const selects = document.querySelectorAll('.warga-select-input');
        selects.forEach(select => {
            const opt = document.createElement('option');
            opt.value = user.id;
            opt.setAttribute('data-balance', user.balance);
            if (select.id === 'deposit-user-select') {
                opt.text = `${user.name} (NIK: ${user.nik}) - Saldo: Rp ${formatRupiah(user.balance)}`;
            } else {
                opt.text = `${user.name} (Saldo: Rp ${formatRupiah(user.balance)})`;
            }
            select.appendChild(opt);
        });
    }

    function removeWargaOption(userId) {
        const selectOptions = document.querySelectorAll(`.warga-select-input option[value="${userId}"]`);
        selectOptions.forEach(opt => opt.remove());
    }

    // 1. KELOLA WARGA: DAFTAR (CREATE)
    document.getElementById('form-warga-store').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        
        fetch('{{ route("admin.warga.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Clear inputs
                this.reset();

                // Remove empty row if present
                const emptyRow = document.getElementById('warga-empty-row');
                if (emptyRow) emptyRow.remove();

                // Append Warga to table
                const tbody = document.getElementById('warga-table-body');
                const row = document.createElement('tr');
                row.id = `warga-row-${data.user.id}`;
                row.innerHTML = `
                    <td class="warga-name-cell"><strong>${data.user.name}</strong></td>
                    <td class="warga-nik-cell"><code>${data.user.nik}</code></td>
                    <td class="warga-phone-cell">${data.user.phone ?? '-'}</td>
                    <td class="warga-address-cell">${data.user.address ?? '-'}</td>
                    <td class="warga-balance-cell text-end fw-bold text-success">Rp 0</td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <button type="button" class="btn btn-outline-success btn-sm px-2 py-0.5" data-bs-toggle="modal" data-bs-target="#editWargaModal${data.user.id}">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button" onclick="deleteWargaAJAX(${data.user.id}, '${data.user.name}')" class="btn btn-outline-danger btn-sm px-2 py-0.5"><i class="bi bi-trash"></i></button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);

                // Add edit modal dynamically
                const modalContainer = document.getElementById('warga-modals-container');
                const modal = document.createElement('div');
                modal.className = "modal fade";
                modal.id = `editWargaModal${data.user.id}`;
                modal.tabIndex = -1;
                modal.innerHTML = `
                    <div class="modal-dialog">
                        <div class="modal-content card-custom">
                            <div class="modal-header card-header-custom rounded-top-4">
                                <h5 class="modal-title font-traditional">Ubah Data Warga</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form class="form-warga-update" data-id="${data.user.id}">
                                @csrf
                                <div class="modal-body text-start">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Nama Lengkap</label>
                                        <input type="text" name="name" class="form-control" value="${data.user.name}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">NIK (16 Digit)</label>
                                        <input type="text" name="nik" class="form-control" value="${data.user.nik}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Tanggal Lahir</label>
                                        <input type="date" name="birth_date" class="form-control" value="${data.user.birth_date}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">No. HP (WhatsApp)</label>
                                        <input type="text" name="phone" class="form-control" value="${data.user.phone ?? ''}">
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold small">Alamat Rumah (RT/RW)</label>
                                        <textarea name="address" rows="2" class="form-control">${data.user.address ?? ''}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-forest btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                `;
                modalContainer.appendChild(modal);

                // Add options to select fields
                addWargaOption(data.user);

                // Update widgets
                document.getElementById('stat-total-warga').innerText = data.stats.total_warga;

                alert(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal mendaftarkan warga.');
        });
    });

    // 2. KELOLA WARGA: UPDATE (EDIT)
    document.addEventListener('submit', function(e) {
        if (e.target && e.target.classList.contains('form-warga-update')) {
            e.preventDefault();
            const form = e.target;
            const userId = form.getAttribute('data-id');
            const formData = new FormData(form);
            formData.append('_method', 'PUT');

            fetch(`{{ url("/admin/warga") }}/${userId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Update table cells
                    const row = document.getElementById(`warga-row-${userId}`);
                    if (row) {
                        row.querySelector('.warga-name-cell strong').innerText = data.user.name;
                        row.querySelector('.warga-nik-cell code').innerText = data.user.nik;
                        row.querySelector('.warga-phone-cell').innerText = data.user.phone ?? '-';
                        row.querySelector('.warga-address-cell').innerText = data.user.address ?? '-';
                    }

                    // Update option listings in selects
                    const options = document.querySelectorAll(`.warga-select-input option[value="${userId}"]`);
                    options.forEach(opt => {
                        const balance = opt.getAttribute('data-balance');
                        if (opt.closest('#deposit-user-select')) {
                            opt.text = `${data.user.name} (NIK: ${data.user.nik}) - Saldo: Rp ${formatRupiah(balance)}`;
                        } else {
                            opt.text = `${data.user.name} (Saldo: Rp ${formatRupiah(balance)})`;
                        }
                    });

                    // Hide modal
                    const modalElement = document.getElementById(`editWargaModal${userId}`);
                    const modalInstance = bootstrap.Modal.getInstance(modalElement);
                    if (modalInstance) modalInstance.hide();

                    alert(data.message);
                }
            })
            .catch(err => {
                console.error(err);
                alert('Gagal mengubah data warga.');
            });
        }
    });

    // 3. KELOLA WARGA: DELETE
    window.deleteWargaAJAX = function(id, name) {
        if (!confirm(`Apakah Anda yakin ingin menghapus akun warga "${name}"? Semua riwayat transaksi akan ikut terhapus.`)) {
            return;
        }

        fetch(`{{ url("/admin/warga") }}/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                _method: 'DELETE'
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Remove row
                document.getElementById(`warga-row-${id}`).remove();

                // Remove modal
                const modal = document.getElementById(`editWargaModal${id}`);
                if (modal) modal.remove();

                // Remove options from selects
                removeWargaOption(id);

                // Update widgets
                document.getElementById('stat-total-warga').innerText = data.stats.total_warga;
                document.getElementById('stat-total-saldo').innerText = 'Rp ' + formatRupiah(data.stats.total_saldo);

                alert(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal menghapus warga.');
        });
    };

    // 4. KELOLA HARGA SAMPAH: TAMBAH KATEGORI (CREATE)
    document.getElementById('form-waste-store').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('{{ route("admin.waste.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                this.reset();

                // Remove empty row
                const emptyRow = document.getElementById('waste-empty-row');
                if (emptyRow) emptyRow.remove();

                // Append category row
                const tbody = document.getElementById('waste-table-body');
                const row = document.createElement('tr');
                row.id = `waste-row-${data.category.id}`;
                row.innerHTML = `
                    <td><strong>${data.category.name}</strong></td>
                    <td class="fw-bold text-success"><span id="price-display-${data.category.id}">Rp ${formatRupiah(data.category.price_per_kg)}</span> / kg</td>
                    <td>
                        <div class="d-flex gap-2">
                            <input type="number" id="price-input-${data.category.id}" class="form-control form-control-sm" style="width: 110px;" value="${parseInt(data.category.price_per_kg)}" required>
                            <button type="button" onclick="updatePriceAJAX(${data.category.id})" class="btn btn-outline-success btn-sm font-traditional"><i class="bi bi-arrow-repeat"></i> Perbarui</button>
                            <button type="button" onclick="deleteCategoryAJAX(${data.category.id}, '${data.category.name}')" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);

                // Add option to waste dropdown
                const select = document.getElementById('deposit-waste-select');
                const opt = document.createElement('option');
                opt.value = data.category.id;
                opt.id = `waste-opt-${data.category.id}`;
                opt.text = `${data.category.name} (Rp ${formatRupiah(data.category.price_per_kg)}/kg)`;
                select.appendChild(opt);

                alert(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal menyimpan kategori sampah.');
        });
    });

    // 5. KELOLA HARGA SAMPAH: UPDATE HARGA
    window.updatePriceAJAX = function(id) {
        const priceInput = document.getElementById('price-input-' + id);
        const newPrice = priceInput.value;
        if(!newPrice || newPrice < 0) {
            alert('Silakan masukkan harga yang valid.');
            return;
        }

        fetch('{{ url("/admin/waste") }}/' + id, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                _method: 'PUT',
                price_per_kg: newPrice
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Update text display dynamically
                document.getElementById('price-display-' + id).innerText = 'Rp ' + data.price;
                
                // Update option text inside select dropdown
                const optionElement = document.getElementById('waste-opt-' + id);
                if (optionElement) {
                    optionElement.innerText = data.name + ' (Rp ' + data.price + '/kg)';
                }
                
                alert('Berhasil! Harga ' + data.name + ' telah diperbarui menjadi Rp ' + data.price + ' / kg.');
            } else {
                alert('Terjadi kesalahan: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal memperbarui harga sampah.');
        });
    };

    // 6. KELOLA HARGA SAMPAH: DELETE
    window.deleteCategoryAJAX = function(id, name) {
        if(!confirm('Apakah Anda yakin ingin menghapus kategori sampah "' + name + '"?')) {
            return;
        }

        fetch('{{ url("/admin/waste") }}/' + id, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                _method: 'DELETE'
            })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Remove the row dynamically
                document.getElementById('waste-row-' + id).remove();
                
                // Remove option element from select dropdown
                const optionElement = document.getElementById('waste-opt-' + id);
                if (optionElement) {
                    optionElement.remove();
                }
                
                alert(data.message);
            } else {
                alert('Terjadi kesalahan: ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal menghapus kategori.');
        });
    };

    // 7. CATAT TRANSAKSI: SETOR SAMPAH (DEPOSIT)
    document.getElementById('form-deposit').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('{{ route("admin.deposit.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                this.reset();

                // Remove empty transaction row
                const emptyRow = document.getElementById('transaction-empty-row');
                if (emptyRow) emptyRow.remove();

                // Append transaction row
                const tbody = document.getElementById('transaction-table-body');
                const row = document.createElement('tr');
                row.id = `transaction-row-${data.transaction.id}`;
                row.innerHTML = `
                    <td>${data.formatted_date}</td>
                    <td><strong>${data.transaction.user.name}</strong></td>
                    <td>
                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-arrow-down-left-circle me-1"></i> Setor</span>
                    </td>
                    <td>${data.transaction.waste_category.name}</td>
                    <td>${data.transaction.weight} kg</td>
                    <td class="fw-bold text-success">+ Rp ${data.formatted_amount}</td>
                    <td><span class="text-muted small">${data.transaction.notes ?? '-'}</span></td>
                    <td class="text-center">
                        <button type="button" onclick="deleteTransactionAJAX(${data.transaction.id}, '${data.transaction.user.name}')" class="btn btn-outline-danger btn-sm py-0.5 px-2 font-traditional"><i class="bi bi-arrow-counterclockwise"></i> Rollback</button>
                    </td>
                `;
                tbody.insertBefore(row, tbody.firstChild);

                // Update Warga Balance inside options
                updateWargaBalanceUI(data.transaction.user_id, data.transaction.user.balance);

                // Update widgets
                document.getElementById('stat-total-saldo').innerText = 'Rp ' + formatRupiah(data.stats.total_saldo);
                document.getElementById('stat-total-sampah').innerHTML = `${formatRupiah(data.stats.total_sampah)} <span class="fs-4 fw-normal">kg</span>`;

                // Update citizens table balance cell
                const balanceCell = document.querySelector(`#warga-row-${data.transaction.user_id} .warga-balance-cell`);
                if (balanceCell) {
                    balanceCell.innerText = `Rp ${formatRupiah(data.transaction.user.balance)}`;
                }

                alert(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal mencatat setoran sampah.');
        });
    });

    // 8. CATAT TRANSAKSI: TARIK SALDO (WITHDRAWAL)
    document.getElementById('form-withdrawal').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);

        fetch('{{ route("admin.withdrawal.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(err => { throw err; });
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                this.reset();

                // Remove empty transaction row
                const emptyRow = document.getElementById('transaction-empty-row');
                if (emptyRow) emptyRow.remove();

                // Append transaction row
                const tbody = document.getElementById('transaction-table-body');
                const row = document.createElement('tr');
                row.id = `transaction-row-${data.transaction.id}`;
                row.innerHTML = `
                    <td>${data.formatted_date}</td>
                    <td><strong>${data.transaction.user.name}</strong></td>
                    <td>
                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle"><i class="bi bi-arrow-up-right-circle me-1"></i> Tarik</span>
                    </td>
                    <td>-</td>
                    <td>-</td>
                    <td class="fw-bold text-danger">- Rp ${data.formatted_amount}</td>
                    <td><span class="text-muted small">${data.transaction.notes ?? '-'}</span></td>
                    <td class="text-center">
                        <button type="button" onclick="deleteTransactionAJAX(${data.transaction.id}, '${data.transaction.user.name}')" class="btn btn-outline-danger btn-sm py-0.5 px-2 font-traditional"><i class="bi bi-arrow-counterclockwise"></i> Rollback</button>
                    </td>
                `;
                tbody.insertBefore(row, tbody.firstChild);

                // Update Warga Balance inside options
                updateWargaBalanceUI(data.transaction.user_id, data.transaction.user.balance);

                // Update widgets
                document.getElementById('stat-total-saldo').innerText = 'Rp ' + formatRupiah(data.stats.total_saldo);

                // Update citizens table balance cell
                const balanceCell = document.querySelector(`#warga-row-${data.transaction.user_id} .warga-balance-cell`);
                if (balanceCell) {
                    balanceCell.innerText = `Rp ${formatRupiah(data.transaction.user.balance)}`;
                }

                alert(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert(err.message || 'Gagal melakukan penarikan saldo.');
        });
    });

    // 9. RIWAYAT TRANSAKSI: HAPUS & ROLLBACK
    window.deleteTransactionAJAX = function(id, userName) {
        if (!confirm(`Apakah Anda yakin ingin menghapus transaksi milik "${userName}"? Saldo warga akan di-rollback (disesuaikan) secara otomatis.`)) {
            return;
        }

        fetch(`{{ url("/admin/transaction") }}/${id}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                _method: 'DELETE'
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Remove row
                document.getElementById(`transaction-row-${id}`).remove();

                // Update Warga Balance inside options
                updateWargaBalanceUI(data.user_id, parseInt(data.new_balance.replace(/\./g, '')));

                // Update widgets
                document.getElementById('stat-total-saldo').innerText = 'Rp ' + formatRupiah(data.stats.total_saldo);
                document.getElementById('stat-total-sampah').innerHTML = `${formatRupiah(data.stats.total_sampah)} <span class="fs-4 fw-normal">kg</span>`;

                // Update citizens table balance cell
                const balanceCell = document.querySelector(`#warga-row-${data.user_id} .warga-balance-cell`);
                if (balanceCell) {
                    balanceCell.innerText = `Rp ${data.new_balance}`;
                }

                alert(data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal melakukan rollback transaksi.');
        });
    };

    // 10. KELOLA INFORMASI DESA: UPDATE
    document.getElementById('form-village-settings').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        fetch('{{ route("admin.settings.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message + ' Silakan muat ulang halaman untuk melihat perubahan judul.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal memperbarui informasi desa.');
        });
    });

    // 11. PROFIL PENGELOLA: UPDATE
    document.getElementById('form-admin-profile').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.append('_method', 'PUT');

        fetch('{{ route("admin.profile.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(err => { throw err; });
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Clear password fields
                this.querySelector('input[name="password"]').value = '';
                this.querySelector('input[name="password_confirmation"]').value = '';
            }
        })
        .catch(err => {
            console.error(err);
            alert(err.message || 'Gagal memperbarui profil admin.');
        });
    });

    // Persist active tab across page reloads
    document.addEventListener("DOMContentLoaded", function() {
        const activeTabId = localStorage.getItem("adminActiveTab");
        if (activeTabId) {
            const tabButton = document.getElementById(activeTabId);
            if (tabButton) {
                const tab = new bootstrap.Tab(tabButton);
                tab.show();
            }
        }

        const tabButtons = document.querySelectorAll('#adminTabs button[data-bs-toggle="tab"]');
        tabButtons.forEach(btn => {
            btn.addEventListener('shown.bs.tab', function(e) {
                localStorage.setItem("adminActiveTab", e.target.id);
            });
        });
    });
</script>
@endsection
