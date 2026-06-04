@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('styles')
<style>
    .detail-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }
    .form-select-custom {
        background-color: rgba(15, 23, 42, 0.5);
        border: 1px solid var(--border-color);
        color: white;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }
    .form-select-custom:focus {
        background-color: rgba(15, 23, 42, 0.8);
        border-color: var(--accent-indigo);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        color: white;
    }
    
    .thumbnail-box {
        width: 50px;
        height: 50px;
        border-radius: 8px;
        background-color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }
    .thumbnail-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
</style>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="gradient-header-card d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0 text-white">Detail Transaksi #TRX-{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</h2>
            <p class="text-white-50 m-0 mt-1">Kelola status pembayaran dan verifikasi rincian belanjaan.</p>
        </div>
        <div>
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Rincian Produk Belanjaan -->
        <div class="col-12 col-lg-8">
            <div class="detail-card">
                <h5 class="fw-bold mb-4 border-bottom pb-2 text-white" style="border-color: var(--border-color)!important;">Rincian Barang Belanja</h5>
                
                <div class="table-responsive">
                    <table class="table table-borderless align-middle m-0 text-nowrap">
                        <thead>
                            <tr class="text-muted" style="border-bottom: 1px solid var(--border-color);">
                                <th style="width: 70px; padding: 12px 8px;">Gambar</th>
                                <th style="padding: 12px 8px;">Produk</th>
                                <th style="padding: 12px 8px;">Harga Satuan</th>
                                <th style="padding: 12px 8px; text-align: center;">Jumlah</th>
                                <th style="padding: 12px 8px; text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalBelanja = 0;
                            @endphp
                            @foreach($transaksi->detailTransaksi as $detail)
                                @php
                                    $subtotal = $detail->harga_satuan * $detail->jumlah;
                                    $totalBelanja += $subtotal;
                                @endphp
                                <tr style="border-bottom: 1px solid rgba(255, 255, 255, 0.04);">
                                    <td style="padding: 12px 8px;">
                                        <div class="thumbnail-box">
                                            @php
                                                // Fallback SVG image
                                                $fallbackSvg = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%2364748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>';
                                                
                                                $jpgPath = public_path('storage/produk/' . $detail->id_produk . '.jpg');
                                                $pngPath = public_path('storage/produk/' . $detail->id_produk . '.png');
                                                $jpegPath = public_path('storage/produk/' . $detail->id_produk . '.jpeg');

                                                $imageSrc = $fallbackSvg;
                                                if (file_exists($jpgPath)) {
                                                    $imageSrc = asset('storage/produk/' . $detail->id_produk . '.jpg');
                                                } elseif (file_exists($pngPath)) {
                                                    $imageSrc = asset('storage/produk/' . $detail->id_produk . '.png');
                                                } elseif (file_exists($jpegPath)) {
                                                    $imageSrc = asset('storage/produk/' . $detail->id_produk . '.jpeg');
                                                }
                                            @endphp
                                            <img src="{{ $imageSrc }}" alt="produk">
                                        </div>
                                    </td>
                                    <td class="text-wrap fw-semibold" style="max-width: 200px; padding: 12px 8px;">{{ $detail->produk->nama_produk ?? 'Produk Dihapus' }}</td>
                                    <td class="text-white-50" style="padding: 12px 8px;">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                    <td style="text-align: center; padding: 12px 8px;">{{ $detail->jumlah }}</td>
                                    <td class="fw-bold text-end" style="padding: 12px 8px;">Rp {{ number_format($subtotal, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <tr>
                                <td colspan="4" class="text-end fw-semibold pt-4 text-muted">Grand Total:</td>
                                <td class="text-end fw-bold pt-4 text-indigo fs-5" style="color: var(--accent-indigo);">Rp {{ number_format($infoUtama->total_pembayaran, 2, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Profil Pelanggan & Form Edit Status -->
        <div class="col-12 col-lg-4">
            <div class="d-flex flex-column gap-4">
                
                <!-- Profil Pelanggan -->
                <div class="detail-card">
                    <h5 class="fw-bold mb-4 border-bottom pb-2 text-white" style="border-color: var(--border-color)!important;">Data Pelanggan</h5>
                    
                    <div class="mb-3">
                        <small class="text-muted d-block">Nama Lengkap</small>
                        <span class="fw-semibold text-white">{{ $transaksi->user->nama }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">No. Telepon / HP</small>
                        <span class="fw-semibold text-white">{{ $transaksi->user->no }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Alamat Email</small>
                        <span class="fw-semibold text-white">{{ $transaksi->user->email }}</span>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block">Metode Pembayaran</small>
                        <span class="badge bg-secondary border border-secondary px-2.5 py-1 text-white-50">{{ $infoUtama->metode_pembayaran }}</span>
                    </div>
                </div>

                <!-- Update Status Form -->
                <div class="detail-card">
                    <h5 class="fw-bold mb-4 border-bottom pb-2 text-white" style="border-color: var(--border-color)!important;">Kelola Status</h5>
                    
                    <form action="{{ route('admin.transaksi.update_status', $transaksi->id_transaksi) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <!-- Status Selection -->
                        <div class="mb-4">
                            <label for="status_pembayaran" class="form-label">Status Pembayaran</label>
                            
                            @if($infoUtama->status_pembayaran === 'Lunas')
                                <select class="form-select form-select-custom w-100 bg-success-subtle text-success border-success" disabled>
                                    <option selected>Lunas (Terkunci)</option>
                                </select>
                                <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i> Transaksi Lunas bersifat final dan terkunci.</small>
                            @else
                                <select name="status_pembayaran" id="status_pembayaran" class="form-select form-select-custom w-100" required>
                                    @if($infoUtama->status_pembayaran === 'Pending')
                                        <option value="Pending" selected>Pending</option>
                                        <option value="Proses">Proses</option>
                                    @elseif($infoUtama->status_pembayaran === 'Proses')
                                        <option value="Proses" selected>Proses</option>
                                        <option value="Lunas">Lunas</option>
                                    @endif
                                </select>
                                <small class="text-muted d-block mt-2"><i class="bi bi-info-circle me-1"></i> Alur status: Pending -> Proses -> Lunas. Status tidak dapat melompati alur.</small>
                            @endif
                        </div>

                        <!-- Submit Button -->
                        @if($infoUtama->status_pembayaran !== 'Lunas')
                            <button type="submit" class="btn btn-auth w-100 rounded-pill py-2.5 fw-bold">
                                <i class="bi bi-arrow-repeat me-1"></i> Perbarui Status
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
