@extends('layouts.app')

@section('title', 'Konfirmasi Checkout')

@section('styles')
<style>
    .checkout-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
    }
    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 8px;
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
    
    .checkout-item {
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 15px;
        margin-bottom: 15px;
    }
    .checkout-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="gradient-header-card d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0 text-white">Konfirmasi Checkout</h2>
            <p class="text-white-50 m-0 mt-1">Selesaikan pesanan Anda dengan memilih metode pembayaran.</p>
        </div>
        <div>
            <a href="{{ route('user.cart.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-cart me-1"></i> Kembali ke Keranjang
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Rincian Barang -->
        <div class="col-12 col-lg-7">
            <div class="checkout-card">
                <h5 class="fw-bold mb-4 border-bottom pb-2 text-white" style="border-color: var(--border-color)!important;">Rincian Pembelian</h5>
                
                @foreach($cart as $id_produk => $item)
                    <div class="d-flex justify-content-between align-items-center checkout-item">
                        <div>
                            <h6 class="fw-semibold text-white mb-1">{{ $item['nama_produk'] }}</h6>
                            <small class="text-muted">{{ $item['jumlah'] }} x Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</small>
                        </div>
                        <span class="fw-bold text-white-50">
                            Rp {{ number_format($item['harga_satuan'] * $item['jumlah'], 2, ',', '.') }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Metode Pembayaran & Grand Total -->
        <div class="col-12 col-lg-5">
            <div class="checkout-card">
                <h5 class="fw-bold mb-4 border-bottom pb-2 text-white" style="border-color: var(--border-color)!important;">Konfirmasi Pembayaran</h5>
                
                <form action="{{ route('user.checkout.process') }}" method="POST">
                    @csrf
                    
                    <!-- Metode Pembayaran -->
                    <div class="mb-4">
                        <label for="metode_pembayaran" class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="metode_pembayaran" 
                                id="metode_pembayaran" 
                                class="form-select form-select-custom w-100 @error('metode_pembayaran') is-invalid @enderror" 
                                required>
                            <option value="" disabled selected>-- Pilih Metode --</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="E-Wallet">E-Wallet (Dana / OVO / GoPay)</option>
                            <option value="Cash / Bayar di Toko">Cash / Bayar di Toko</option>
                        </select>
                        @error('metode_pembayaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="border-secondary mb-4" style="opacity: 0.15;">

                    <!-- Grand Total -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-6 text-muted">Total Pembayaran</span>
                        <h3 class="fw-bold text-indigo m-0" style="color: var(--accent-indigo);">
                            Rp {{ number_format($totalBelanja, 2, ',', '.') }}
                        </h3>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-auth w-100 rounded-pill py-2.5 fw-bold">
                        <i class="bi bi-check-circle me-1"></i> Konfirmasi Pemesanan
                    </button>
                    
                    <a href="{{ route('user.cart.index') }}" class="btn btn-outline-secondary w-100 rounded-pill py-2.5 mt-2">
                        Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
@endsection
