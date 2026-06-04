@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('styles')
<style>
    .cart-thumbnail {
        width: 60px;
        height: 60px;
        border-radius: 8px;
        background-color: #0f172a;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid var(--border-color);
    }
    .cart-thumbnail img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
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
    
    .qty-input {
        width: 70px;
        background-color: rgba(15, 23, 42, 0.5);
        border: 1px solid var(--border-color);
        color: white;
        border-radius: 6px;
        padding: 5px 8px;
        text-align: center;
    }
    .qty-input:focus {
        border-color: var(--accent-indigo);
        outline: none;
    }
    
    .summary-card {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
</style>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="gradient-header-card d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0 text-white">Keranjang Belanja</h2>
            <p class="text-white-50 m-0 mt-1">Periksa item belanjaan Anda sebelum memproses checkout.</p>
        </div>
        <div>
            <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-shop me-1"></i> Lanjut Belanja
            </a>
        </div>
    </div>

    @if(count($cart) > 0)
        <div class="row g-4">
            <!-- Cart Items List -->
            <div class="col-12 col-lg-8">
                <div class="table-responsive table-custom mb-3">
                    <table class="table table-borderless m-0 text-nowrap">
                        <thead>
                            <tr>
                                <th style="width: 80px;">Gambar</th>
                                <th>Produk</th>
                                <th>Harga Satuan</th>
                                <th style="width: 150px;">Jumlah</th>
                                <th>Subtotal</th>
                                <th style="width: 80px; text-align: center;">Hapus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id_produk => $item)
                                <tr>
                                    <td>
                                        <div class="cart-thumbnail">
                                            @php
                                                // Fallback SVG image
                                                $fallbackSvg = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%2364748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>';
                                                
                                                $jpgPath = public_path('storage/produk/' . $id_produk . '.jpg');
                                                $pngPath = public_path('storage/produk/' . $id_produk . '.png');
                                                $jpegPath = public_path('storage/produk/' . $id_produk . '.jpeg');

                                                $imageSrc = $fallbackSvg;
                                                if (file_exists($jpgPath)) {
                                                    $imageSrc = asset('storage/produk/' . $id_produk . '.jpg');
                                                } elseif (file_exists($pngPath)) {
                                                    $imageSrc = asset('storage/produk/' . $id_produk . '.png');
                                                } elseif (file_exists($jpegPath)) {
                                                    $imageSrc = asset('storage/produk/' . $id_produk . '.jpeg');
                                                }
                                            @endphp
                                            <img src="{{ $imageSrc }}" alt="produk">
                                        </div>
                                    </td>
                                    <td class="text-wrap fw-semibold" style="max-width: 200px;">{{ $item['nama_produk'] }}</td>
                                    <td class="text-white-50">Rp {{ number_format($item['harga_satuan'], 0, ',', '.') }}</td>
                                    <td>
                                        <!-- Update Quantity Form -->
                                        <form action="{{ route('user.cart.update', $id_produk) }}" method="POST" class="d-flex align-items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" 
                                                   name="jumlah" 
                                                   class="qty-input" 
                                                   value="{{ $item['jumlah'] }}" 
                                                   min="1" 
                                                   max="{{ $item['stock'] }}" 
                                                   required>
                                            <button type="submit" class="btn btn-sm btn-outline-secondary p-1 px-2 border-secondary-subtle" title="Perbarui">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="fw-bold text-indigo" style="color: var(--accent-indigo);">
                                        Rp {{ number_format($item['harga_satuan'] * $item['jumlah'], 2, ',', '.') }}
                                    </td>
                                    <td>
                                        <!-- Remove Item Form -->
                                        <form action="{{ route('user.cart.destroy', $id_produk) }}" method="POST" class="text-center">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger border-danger-subtle rounded-circle p-2 d-inline-flex justify-content-center align-items-center" style="width: 34px; height: 34px;">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Clear Cart Button -->
                <div class="d-flex justify-content-start">
                    <form action="{{ route('user.cart.clear') }}" method="POST" id="clear-cart-form">
                        @csrf
                        <button type="button" class="btn btn-outline-danger rounded-pill px-4" id="btn-clear-cart">
                            <i class="bi bi-trash-fill me-1"></i> Kosongkan Keranjang
                        </button>
                    </form>
                </div>
            </div>

            <!-- Cart Summary side widget -->
            <div class="col-12 col-lg-4">
                <div class="card summary-card">
                    <h5 class="fw-bold mb-4 border-bottom pb-2 text-white" style="border-color: var(--border-color)!important;">Ringkasan Order</h5>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Total Jumlah Barang</span>
                        <span class="fw-medium text-white">{{ count($cart) }} macam</span>
                    </div>
                    
                    <hr class="border-secondary mb-4" style="opacity: 0.15;">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="fs-6 fw-semibold text-white">Grand Total</span>
                        <h4 class="fw-bold text-indigo m-0" style="color: var(--accent-indigo);">
                            Rp {{ number_format($totalBelanja, 2, ',', '.') }}
                        </h4>
                    </div>

                    <!-- Checkout Redirect Button -->
                    <a href="{{ route('user.checkout.show') }}" class="btn btn-auth w-100 rounded-pill py-2.5 fw-bold text-center">
                        Lanjut Ke Pembayaran <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State Design for Cart -->
        <div class="card card-custom p-5 text-center">
            <div class="p-4">
                <i class="bi bi-cart-x text-muted mb-3" style="font-size: 4.5rem;"></i>
                <h4 class="fw-bold text-white mt-3">Keranjang Belanja Anda Kosong</h4>
                <p class="text-muted mx-auto" style="max-width: 400px;">Anda belum menambahkan produk apapun ke dalam keranjang. Silakan kembali ke katalog untuk mulai belanja.</p>
                <a href="{{ route('user.dashboard') }}" class="btn btn-auth rounded-pill px-4 mt-3" style="width: auto;">
                    <i class="bi bi-shop me-1"></i> Belanja Sekarang
                </a>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnClearCart = document.getElementById('btn-clear-cart');
        if (btnClearCart) {
            btnClearCart.addEventListener('click', function() {
                const form = document.getElementById('clear-cart-form');
                
                Swal.fire({
                    title: 'Kosongkan keranjang?',
                    text: "Seluruh item belanjaan Anda di keranjang akan dihapus!",
                    icon: 'warning',
                    showCancelButton: true,
                    background: '#1e293b',
                    color: '#ffffff',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Kosongkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        }
    });
</script>
@endsection
