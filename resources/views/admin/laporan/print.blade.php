<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Penjualan BestKom</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #000;
            background-color: #fff;
            padding: 20px;
            font-size: 12px;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            font-size: 22px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #555;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 4px 0;
            font-size: 12px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 10px;
            text-align: left;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-transform: uppercase;
            font-size: 11px;
            font-weight: bold;
        }
        .text-right {
            text-align: right !important;
        }
        .text-center {
            text-align: center !important;
        }
        .total-box {
            margin-top: 25px;
            text-align: right;
            font-size: 14px;
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 12px;
        }
        
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print();">

    <!-- Header Dokumen -->
    <div class="header">
        <h2>Laporan Penjualan BestKom</h2>
        <p>Sistem Informasi Penjualan Produk Komputer Berbasis Web</p>
    </div>

    <!-- Informasi Cetak -->
    <table class="info-table">
        <tr>
            <td style="width: 150px;"><strong>Tanggal Cetak:</strong></td>
            <td>{{ now()->translatedFormat('d F Y, H:i') }}</td>
        </tr>
        <tr>
            <td><strong>Periode Laporan:</strong></td>
            <td>
                @if(!empty($tanggalMulai) && !empty($tanggalSelesai))
                    {{ \Carbon\Carbon::parse($tanggalMulai)->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($tanggalSelesai)->translatedFormat('d F Y') }}
                @else
                    Semua Periode
                @endif
            </td>
        </tr>
    </table>

    <!-- Tabel Data Transaksi -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 40px;" class="text-center">No</th>
                <th>No. Transaksi</th>
                <th>Tanggal Pembelian</th>
                <th>Nama Pelanggan</th>
                <th>Metode Pembayaran</th>
                <th class="text-right">Total Pendapatan (Lunas)</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($dataLaporan as $row)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td style="font-family: monospace;">#TRX-{{ str_pad($row->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ \Carbon\Carbon::parse($row->tanggal_transaksi)->translatedFormat('d F Y, H:i') }}</td>
                    <td>{{ $row->nama_pelanggan }}</td>
                    <td>{{ $row->metode_pembayaran }}</td>
                    <td class="text-right fw-bold" style="font-weight: bold;">Rp {{ number_format($row->total_bayar, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Grand Total Box -->
    <div class="total-box">
        Total Rekap Pendapatan: Rp {{ number_format($totalPendapatan, 2, ',', '.') }}
    </div>

</body>
</html>
