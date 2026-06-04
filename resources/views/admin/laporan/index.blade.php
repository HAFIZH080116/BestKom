@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('styles')
<style>
    .report-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    .table-custom {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        overflow: hidden;
    }
    .table-custom th {
        background-color: rgba(15, 23, 42, 0.4);
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--border-color);
        padding: 16px;
    }
    .table-custom td {
        padding: 16px;
        border-bottom: 1px solid var(--border-color);
        color: #f1f5f9;
        vertical-align: middle;
    }
    .table-custom tr:last-child td {
        border-bottom: none;
    }
    
    .filter-box {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 20px;
    }
    
    .form-control-custom {
        background-color: rgba(15, 23, 42, 0.4);
        border: 1px solid var(--border-color);
        color: white;
        border-radius: 8px;
        padding: 8px 12px;
    }
    .form-control-custom:focus {
        background-color: rgba(15, 23, 42, 0.6);
        border-color: var(--accent-indigo);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        color: white;
    }
</style>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="gradient-header-card d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0 text-white">Laporan Keuangan Penjualan</h2>
            <p class="text-white-50 m-0 mt-1">Laporan rekapitulasi pendapatan khusus transaksi dengan status pembayaran Lunas.</p>
        </div>
    </div>

    <!-- Filters & Actions -->
    <div class="filter-box mb-4">
        <form action="{{ route('admin.laporan.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4 col-lg-3">
                <label for="tanggal_mulai" class="form-label text-muted fs-7 mb-1.5">Tanggal Mulai</label>
                <input type="date" 
                       name="tanggal_mulai" 
                       id="tanggal_mulai" 
                       class="form-control form-control-custom w-100" 
                       value="{{ $tanggalMulai }}">
            </div>
            
            <div class="col-12 col-md-4 col-lg-3">
                <label for="tanggal_selesai" class="form-label text-muted fs-7 mb-1.5">Tanggal Selesai</label>
                <input type="date" 
                       name="tanggal_selesai" 
                       id="tanggal_selesai" 
                       class="form-control form-control-custom w-100" 
                       value="{{ $tanggalSelesai }}">
            </div>
            
            <div class="col-12 col-md-4 col-lg-6 d-flex gap-2">
                <button type="submit" class="btn btn-auth rounded-pill px-4 py-2" style="width: auto;">
                    <i class="bi bi-funnel me-1"></i> Filter Laporan
                </button>
                
                @if($dataLaporan->count() > 0)
                    <a href="{{ route('admin.laporan.print', ['tanggal_mulai' => $tanggalMulai, 'tanggal_selesai' => $tanggalSelesai]) }}" 
                       target="_blank" 
                       class="btn btn-outline-info border-info-subtle rounded-pill px-4 py-2">
                        <i class="bi bi-printer me-1"></i> Cetak PDF
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Financial Widget Cards -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-lg-4">
            <div class="report-card d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted text-uppercase fw-semibold mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.5px;">Rekap Pendapatan Bersih</small>
                    <h3 class="fw-bold text-success m-0">Rp {{ number_format($totalPendapatan, 2, ',', '.') }}</h3>
                </div>
                <div class="bg-success-subtle border border-success text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                    <i class="bi bi-currency-dollar fs-5"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-4">
            <div class="report-card d-flex align-items-center justify-content-between">
                <div>
                    <small class="text-muted text-uppercase fw-semibold mb-1 d-block" style="font-size: 0.7rem; letter-spacing: 0.5px;">Jumlah Transaksi Lunas</small>
                    <h3 class="fw-bold text-white m-0">{{ $dataLaporan->count() }} Order</h3>
                </div>
                <div class="bg-info-subtle border border-info text-info rounded-circle d-flex align-items-center justify-content-center" style="width: 46px; height: 46px;">
                    <i class="bi bi-cart-check fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Table -->
    @if($dataLaporan->count() > 0)
        <div class="table-responsive table-custom mb-3">
            <table class="table table-borderless m-0 text-nowrap">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>No. Transaksi</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode Pembayaran</th>
                        <th class="text-end">Total Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach($dataLaporan as $row)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="fw-semibold">#TRX-{{ str_pad($row->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->tanggal_transaksi)->translatedFormat('d F Y, H:i') }}</td>
                            <td class="fw-medium">{{ $row->nama_pelanggan }}</td>
                            <td>{{ $row->metode_pembayaran }}</td>
                            <td class="fw-bold text-end text-success">
                                Rp {{ number_format($row->total_bayar, 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <!-- Empty State Design -->
        <div class="card card-custom p-5 text-center">
            <div class="p-4">
                <i class="bi bi-file-earmark-bar-graph text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="fw-bold text-white mt-3">Tidak Ada Data Penjualan</h4>
                <p class="text-muted mx-auto" style="max-width: 400px;">Tidak ditemukan data transaksi berstatus **Lunas** pada rentang tanggal terpilih.</p>
            </div>
        </div>
    @endif
@endsection
