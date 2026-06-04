@extends('layouts.app')

@section('title', 'Kelola Transaksi')

@section('styles')
<style>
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
    
    .search-input-group {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 10px;
        padding: 3px;
    }
    .search-input-group input {
        background: none;
        border: none;
        color: #ffffff;
        box-shadow: none!important;
    }
    .search-input-group input::placeholder {
        color: var(--text-muted);
    }
    .search-input-group .btn-search {
        background-color: var(--accent-indigo);
        border: none;
        color: white;
        border-radius: 8px;
        padding: 6px 14px;
        font-weight: 500;
    }
</style>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="gradient-header-card d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0 text-white">Kelola Transaksi Penjualan</h2>
            <p class="text-white-50 m-0 mt-1">Pantau pembayaran, kelola alur status transaksi, dan periksa detail belanja pelanggan.</p>
        </div>
    </div>

    <!-- Search Area -->
    <div class="row mb-4">
        <div class="col-12 col-md-6 col-lg-4">
            <form action="{{ route('admin.transaksi.index') }}" method="GET">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari ID transaksi atau nama pelanggan..." 
                           value="{{ $search }}">
                    @if(!empty($search))
                        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary border-0 d-flex align-items-center text-muted">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    @endif
                    <button class="btn btn-search ms-2" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Table -->
    @if($daftarTransaksi->count() > 0)
        <div class="table-responsive table-custom mb-3">
            <table class="table table-borderless m-0 text-nowrap">
                <thead>
                    <tr>
                        <th>ID Transaksi</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode Bayar</th>
                        <th>Total Pembayaran</th>
                        <th>Status</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($daftarTransaksi as $transaksi)
                        @php
                            // Ambil detail pertama dari detail_transaksi
                            $detail = $transaksi->detailTransaksi->first();
                            $status = $detail->status_pembayaran ?? 'Pending';
                            $metode = $detail->metode_pembayaran ?? '-';
                            $total = $detail->total_pembayaran ?? 0;
                        @endphp
                        <tr>
                            <td class="fw-semibold">#TRX-{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y, H:i') }}</td>
                            <td class="fw-medium">{{ $transaksi->user->nama }}</td>
                            <td>{{ $metode }}</td>
                            <td class="fw-bold text-indigo" style="color: var(--accent-indigo);">
                                Rp {{ number_format($total, 2, ',', '.') }}
                            </td>
                            <td>
                                @if($status === 'Lunas')
                                    <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill">Lunas</span>
                                @elseif($status === 'Proses')
                                    <span class="badge bg-info-subtle text-info border border-info px-3 py-2 rounded-pill">Proses</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning px-3 py-2 rounded-pill">Pending</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center">
                                    <a href="{{ route('admin.transaksi.show', $transaksi->id_transaksi) }}" class="btn btn-sm btn-outline-primary border-primary-subtle d-flex align-items-center gap-1 rounded-pill px-3 py-1.5">
                                        <i class="bi bi-eye"></i> Detail & Kelola Status
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $daftarTransaksi->links() }}
        </div>
    @else
        <!-- Empty State Design -->
        <div class="card card-custom p-5 text-center">
            <div class="p-4">
                <i class="bi bi-receipt text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="fw-bold text-white mt-3">Tidak Ada Transaksi</h4>
                <p class="text-muted mx-auto" style="max-width: 420px;">Belum ada pesanan belanja yang terekam di sistem atau kata kunci pencarian transaksi tidak ditemukan.</p>
                @if(!empty($search))
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-auth rounded-pill px-4 mt-2" style="width: auto;">Tampilkan Semua Transaksi</a>
                @endif
            </div>
        </div>
    @endif
@endsection
