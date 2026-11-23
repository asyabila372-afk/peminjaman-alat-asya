<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi Peminjaman Alat</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #23262B;
            background-color: #fff;
            margin: 20mm 15mm;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #23262B;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16pt;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .header p {
            font-size: 10pt;
            color: #6B7177;
            margin: 4px 0 0 0;
        }
        .meta-info {
            display: flex;
            justify-content: space-between;
            font-size: 9.5pt;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }
        table th, table td {
            border: 1px solid #DCDFE3;
            padding: 7px 10px;
            text-align: left;
            vertical-align: top;
        }
        table th {
            background-color: #F3F4F1;
            font-weight: bold;
            color: #23262B;
        }
        .font-mono {
            font-family: "Courier New", Courier, monospace;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-box {
            margin-top: 15px;
            text-align: right;
            font-size: 10pt;
            font-weight: bold;
        }
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            page-break-inside: avoid;
        }
        .signature-box {
            width: 200px;
            text-align: center;
            font-size: 10pt;
        }
        .signature-space {
            height: 70px;
        }
        .no-print {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 8px 16px;
            background-color: #2B5D63;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 10pt;
            text-decoration: none;
        }
        .btn-outline {
            background-color: transparent;
            color: #23262B;
            border: 1px solid #DCDFE3;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn">Cetak Dokumen / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-outline">Tutup Jendela</button>
    </div>

    <div class="header">
        <h1>Laporan Sirkulasi & Peminjaman Alat Laboratorium</h1>
        <p>Sistem Informasi Manajemen Peminjaman Alat Bengkel & Laboratorium Terpadu</p>
    </div>

    <div class="meta-info">
        <div>
            <strong>Periode:</strong>
            @if ($startDate && $endDate)
                {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @elseif ($startDate)
                Mulai {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
            @elseif ($endDate)
                Hingga {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
            @else
                Semua Riwayat Transaksi
            @endif
        </div>
        <div>
            <strong>Dicetak Pada:</strong> {{ now()->format('d/m/Y H:i') }} WIB
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 25px;">No</th>
                <th>Nama Peminjam</th>
                <th>Daftar Alat yang Dipinjam</th>
                <th>Tgl Pinjam</th>
                <th>Batas Kembali</th>
                <th>Tgl Kembali</th>
                <th class="text-right">Denda</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $index => $pinjam)
                <tr>
                    <td class="text-center font-mono">{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ $pinjam->peminjam->name ?? '-' }}</strong><br>
                        <small class="font-mono">{{ $pinjam->peminjam->username ?? '' }}</small>
                    </td>
                    <td>
                        @foreach ($pinjam->detailPeminjaman as $d)
                            <div>• {{ $d->alat->nama_alat ?? '-' }} ({{ $d->jumlah }} unit)</div>
                        @endforeach
                    </td>
                    <td class="font-mono">{{ $pinjam->tanggal_pinjam->format('d/m/Y') }}</td>
                    <td class="font-mono">{{ $pinjam->tanggal_kembali_rencana->format('d/m/Y') }}</td>
                    <td class="font-mono">
                        {{ $pinjam->pengembalian?->tanggal_dikembalikan ? $pinjam->pengembalian->tanggal_dikembalikan->format('d/m/Y') : '-' }}
                    </td>
                    <td class="text-right font-mono">
                        @if ($pinjam->pengembalian && $pinjam->pengembalian->denda > 0)
                            Rp {{ number_format($pinjam->pengembalian->denda, 0, ',', '.') }}<br>
                            <small>({{ $pinjam->pengembalian->status_pembayaran === 'lunas' ? 'Lunas' : ($pinjam->pengembalian->status_pembayaran === 'menunggu_verifikasi' ? 'Verifikasi' : 'Belum Bayar') }})</small>
                        @else
                            Rp 0
                        @endif
                    </td>
                    <td>{{ ucfirst($pinjam->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada transaksi yang tercatat dalam periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="total-box">
        Total Penerimaan Denda: <span class="font-mono">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <p>Mengetahui,<br>Kepala Laboratorium / Bengkel</p>
            <div class="signature-space"></div>
            <p><strong>( ........................................ )</strong><br>NIP. .....................................</p>
        </div>

        <div class="signature-box">
            <p>Dibuat oleh,<br>Petugas Pengelola Alat</p>
            <div class="signature-space"></div>
            <p><strong>{{ auth()->user()->name }}</strong><br>ID Petugas: #{{ auth()->id() }}</p>
        </div>
    </div>
</body>
</html>
