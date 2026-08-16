<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Tabungan Sampah - {{ $warga->name }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #333333;
            line-height: 1.4;
            font-size: 12pt;
            margin: 0;
            padding: 10px;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #2D5A27;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 18pt;
            margin: 0;
            color: #2D5A27;
            text-transform: uppercase;
        }
        .header h2 {
            font-size: 14pt;
            margin: 5px 0 0 0;
            font-weight: normal;
        }
        .header p {
            font-size: 10pt;
            margin: 5px 0 0 0;
            font-style: italic;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 0;
            vertical-align: top;
        }
        .info-table td.label {
            width: 25%;
            font-weight: bold;
        }
        .info-table td.colon {
            width: 2%;
        }
        .summary-container {
            margin-bottom: 20px;
            background-color: #FAF6F0;
            border: 1px solid #D9C8B5;
            padding: 15px;
        }
        .summary-title {
            font-size: 12pt;
            font-weight: bold;
            color: #2D5A27;
            margin-top: 0;
            margin-bottom: 10px;
            border-bottom: 1px solid #D9C8B5;
            padding-bottom: 5px;
        }
        .summary-table {
            width: 100%;
        }
        .summary-table td {
            padding: 4px 0;
        }
        .summary-table .amount {
            text-align: right;
            font-weight: bold;
            font-size: 13pt;
            color: #2D5A27;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .main-table th, .main-table td {
            border: 1px solid #cccccc;
            padding: 8px;
            font-size: 10pt;
        }
        .main-table th {
            background-color: #F0E5D8;
            color: #3E362E;
            text-align: left;
            font-weight: bold;
        }
        .text-right {
            text-align: right;
        }
        .text-success {
            color: #2D5A27;
            font-weight: bold;
        }
        .text-danger {
            color: #b02a37;
            font-weight: bold;
        }
        .footer-sig {
            margin-top: 50px;
            width: 100%;
        }
        .footer-sig td {
            width: 50%;
            text-align: center;
        }
    </style>
</head>
<body>

    <!-- Header / Kop Surat -->
    <div class="header">
        <h1>Bank Sampah "Guyub Rukun"</h1>
        <h2>Desa Sukamaju, Kecamatan Kemakmuran</h2>
        <p>Alamat: Balai RT 02 / RW 01 Desa Sukamaju. Email: info@banksampah.desa</p>
    </div>

    <!-- Informasi Nasabah -->
    <table class="info-table">
        <tr>
            <td class="label">Nama Nasabah</td>
            <td class="colon">:</td>
            <td><strong>{{ $warga->name }}</strong></td>
            <td class="label">Tanggal Cetak</td>
            <td class="colon">:</td>
            <td>{{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">NIK</td>
            <td class="colon">:</td>
            <td><code>{{ $warga->nik }}</code></td>
            <td class="label">No. HP</td>
            <td class="colon">:</td>
            <td>{{ $warga->phone ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Alamat</td>
            <td class="colon">:</td>
            <td colspan="4">{{ $warga->address ?? '-' }}</td>
        </tr>
    </table>

    <!-- Ringkasan Saldo -->
    <div class="summary-container">
        <div class="summary-title">Ringkasan Tabungan Sampah</div>
        <table class="summary-table">
            <tr>
                <td>Total Setor Sampah</td>
                <td>:</td>
                <td>{{ number_format($stats['total_weight'], 1, ',', '.') }} kg</td>
                <td style="text-align: right;"><strong>SALDO AKTIF SAAT INI</strong></td>
            </tr>
            <tr>
                <td>Total Pendapatan Kotor</td>
                <td>:</td>
                <td>Rp {{ number_format($stats['total_earned'], 0, ',', '.') }}</td>
                <td rowspan="2" class="amount" style="vertical-align: middle;">
                    Rp {{ number_format($stats['balance'], 0, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td>Total Uang Dicairkan</td>
                <td>:</td>
                <td>Rp {{ number_format($stats['total_withdrawn'], 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <!-- Tabel Riwayat Mutasi -->
    <h3 style="color: #2D5A27; border-bottom: 1px solid #2D5A27; padding-bottom: 5px;">Catatan Buku Tabungan</h3>
    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 15%;">Tanggal</th>
                <th style="width: 20%;">Jenis Transaksi</th>
                <th style="width: 45%;">Keterangan Sampah (Berat)</th>
                <th style="width: 20%; text-align: right;">Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($t->date)->translatedFormat('d M Y') }}</td>
                    <td>
                        {{ $t->type === 'deposit' ? 'Setor Sampah' : 'Tarik Tunai' }}
                    </td>
                    <td>
                        @if($t->type === 'deposit')
                            {{ $t->wasteCategory->name ?? 'Kategori Dihapus' }} ({{ $t->weight }} kg)
                        @else
                            Penarikan Tunai
                        @endif
                    </td>
                    <td class="text-right {{ $t->type === 'deposit' ? 'text-success' : 'text-danger' }}">
                        {{ $t->type === 'deposit' ? '+' : '-' }} Rp {{ number_format($t->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; font-style: italic;">Belum ada riwayat transaksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tanda Tangan -->
    <table class="footer-sig">
        <tr>
            <td>
                Warga Nasabah,<br><br><br><br>
                <strong>( {{ $warga->name }} )</strong>
            </td>
            <td>
                Pengelola Bank Sampah,<br><br><br><br>
                <strong>( ____________________ )</strong>
            </td>
        </tr>
    </table>

</body>
</html>
