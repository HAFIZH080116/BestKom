@extends('layouts.app')

@section('title', 'Katalog Belanja')

@section('styles')
<style>
    /* Custom tabs styling */
    .custom-tabs {
        border-bottom: 1px solid var(--border-color);
    }
    .custom-tabs .nav-link {
        color: var(--text-muted);
        border: none;
        padding: 12px 20px;
        font-weight: 500;
        transition: all 0.2s ease;
        border-radius: 0;
        border-bottom: 2px solid transparent;
    }
    .custom-tabs .nav-link:hover {
        color: #ffffff;
        background: none;
    }
    .custom-tabs .nav-link.active {
        color: var(--accent-indigo);
        background: none;
        border-bottom-color: var(--accent-indigo);
    }

    /* Product Card Styling */
    .product-card {
        border: 1px solid var(--border-color);
        background-color: var(--bg-secondary);
        border-radius: 14px;
        overflow: hidden;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .product-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.25);
        border-color: rgba(99, 102, 241, 0.25);
    }
    .product-image-container {
        position: relative;
        background-color: #0f172a;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid var(--border-color);
    }
    .product-image-container img {
        max-height: 100%;
        max-width: 100%;
        object-fit: contain;
    }
    .product-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .product-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 8px;
        color: #ffffff;
    }
    .product-price {
        font-size: 1.2rem;
        font-weight: 700;
        color: var(--accent-indigo);
        margin-bottom: 12px;
    }
    .product-desc {
        color: var(--text-muted);
        font-size: 0.875rem;
        margin-bottom: 15px;
        flex-grow: 1;
    }
    
    /* Search Bar Styling */
    .search-input-group {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 5px;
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
        padding: 8px 18px;
        font-weight: 500;
        transition: background-color 0.2s ease;
    }
    .search-input-group .btn-search:hover {
        background-color: #4f46e5;
    }

    /* History Table Styling */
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
</style>
@endsection

@section('content')
    @php
        $activeTab = request('tab', 'products');
    @endphp
    <!-- Top Greeting Header -->
    <div class="gradient-header-card d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold m-0 text-white">Halo, {{ Auth::user()->nama }}!</h2>
            <p class="text-white-50 m-0 mt-1">Temukan berbagai produk komputer terbaik dengan harga bersaing disini.</p>
        </div>
        <!-- Quick Cart Summary Badge -->
        <div class="d-flex align-items-center">
            <span class="badge bg-secondary p-3 rounded-pill border border-secondary d-flex align-items-center gap-2 text-white-50">
                <i class="bi bi-cart3 text-indigo" style="font-size: 1.1rem; color: var(--accent-indigo);"></i> 
                Keranjang: <strong class="text-white">{{ $cartCount }} Item</strong>
            </span>
        </div>
    </div>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs custom-tabs mb-4" id="userDashboardTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab !== 'history' ? 'active' : '' }}" id="products-tab" data-bs-toggle="tab" data-bs-target="#products-pane" type="button" role="tab" aria-controls="products-pane" aria-selected="{{ $activeTab !== 'history' ? 'true' : 'false' }}">
                <i class="bi bi-grid-3x3-gap me-2"></i>Katalog Produk
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $activeTab === 'history' ? 'active' : '' }}" id="history-tab" data-bs-toggle="tab" data-bs-target="#history-pane" type="button" role="tab" aria-controls="history-pane" aria-selected="{{ $activeTab === 'history' ? 'true' : 'false' }}">
                <i class="bi bi-clock-history me-2"></i>Riwayat Belanja
            </button>
        </li>
    </ul>

    <!-- Tab Contents -->
    <div class="tab-content" id="userDashboardTabContent">
        <!-- Products Tab Pane -->
        <div class="tab-pane fade {{ $activeTab !== 'history' ? 'show active' : '' }}" id="products-pane" role="tabpanel" aria-labelledby="products-tab" tabindex="0">
            <!-- Search & Filter Area -->
            <div class="row mb-4">
                <div class="col-12 col-md-8 col-lg-6">
                    <form action="{{ route('user.dashboard') }}" method="GET">
                        <div class="input-group search-input-group">
                            <span class="input-group-text bg-transparent border-0 text-muted">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   class="form-control" 
                                   placeholder="Cari produk berdasarkan nama..." 
                                   value="{{ $search }}">
                            @if(!empty($search))
                                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary border-0 d-flex align-items-center text-muted">
                                    <i class="bi bi-x-circle-fill"></i>
                                </a>
                            @endif
                            <button class="btn btn-search ms-2" type="submit">Cari</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Product Grid -->
            @if($daftarProduk->count() > 0)
                <div class="row g-4">
                    @foreach($daftarProduk as $produk)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card product-card">
                                <!-- Image Area with Fallback SVG -->
                                <div class="product-image-container">
                                    @php
                                        // Inline SVG placeholder as robust no-image fallback
                                        $fallbackSvg = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 24 24" fill="none" stroke="%23475569" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"></rect><line x1="1" y1="20" x2="23" y2="20"></line><circle cx="12" cy="10" r="4"></circle></svg>';
                                        
                                        $jpgPath = public_path('storage/produk/' . $produk->id_produk . '.jpg');
                                        $pngPath = public_path('storage/produk/' . $produk->id_produk . '.png');
                                        $jpegPath = public_path('storage/produk/' . $produk->id_produk . '.jpeg');

                                        $imageSrc = $fallbackSvg;
                                        if (file_exists($jpgPath)) {
                                            $imageSrc = asset('storage/produk/' . $produk->id_produk . '.jpg');
                                        } elseif (file_exists($pngPath)) {
                                            $imageSrc = asset('storage/produk/' . $produk->id_produk . '.png');
                                        } elseif (file_exists($jpegPath)) {
                                            $imageSrc = asset('storage/produk/' . $produk->id_produk . '.jpeg');
                                        }
                                    @endphp
                                    <img src="{{ $imageSrc }}" alt="{{ $produk->nama_produk }}">
                                    <!-- Stock badge -->
                                    <div class="position-absolute top-2 start-2" style="top: 10px; left: 10px;">
                                        @if($produk->stock > 0)
                                            <span class="badge bg-success rounded-pill">Stok: {{ $produk->stock }}</span>
                                        @else
                                            <span class="badge bg-danger rounded-pill">Habis</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="product-card-body">
                                    <h6 class="product-title text-truncate" title="{{ $produk->nama_produk }}">{{ $produk->nama_produk }}</h6>
                                    <div class="product-price">Rp {{ number_format($produk->harga_satuan, 0, ',', '.') }}</div>
                                    <p class="product-desc">{{ Str::limit($produk->deskripsi ?? 'Tidak ada deskripsi produk.', 60) }}</p>
                                    
                                    <!-- Add to Cart (Session Cart Store) -->
                                    @if($produk->stock > 0)
                                        <form action="{{ route('user.cart.store') }}" method="POST" class="mt-auto">
                                            @csrf
                                            <input type="hidden" name="id_produk" value="{{ $produk->id_produk }}">
                                            <input type="hidden" name="jumlah" value="1">
                                            <button type="submit" class="btn btn-primary w-100 rounded-pill fw-medium border-0 btn-auth" style="background: var(--accent-indigo);">
                                                <i class="bi bi-cart-plus me-1"></i> Beli Sekarang
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary w-100 rounded-pill mt-auto fw-medium border-0" disabled>
                                            Stok Habis
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination Links -->
                <div class="d-flex justify-content-center mt-5">
                    {{ $daftarProduk->links() }}
                </div>
            @else
                <!-- Empty State Design for Products -->
                <div class="card card-custom p-5 text-center mt-4">
                    <div class="p-4">
                        <i class="bi bi-search text-muted mb-3" style="font-size: 3.5rem;"></i>
                        <h4 class="fw-bold text-white mt-3">Produk Tidak Ditemukan</h4>
                        <p class="text-muted mx-auto" style="max-width: 400px;">Kami tidak dapat menemukan produk dengan kata kunci tersebut. Silakan gunakan kata kunci pencarian yang lain.</p>
                        <a href="{{ route('user.dashboard') }}" class="btn btn-sm btn-auth rounded-pill px-4 mt-2" style="width: auto;">Tampilkan Semua Produk</a>
                    </div>
                </div>
            @endif
        </div>

        <!-- History Tab Pane -->
        <div class="tab-pane fade {{ $activeTab === 'history' ? 'show active' : '' }}" id="history-pane" role="tabpanel" aria-labelledby="history-tab" tabindex="0">
            @if($riwayatTransaksi->count() > 0)
                <div class="table-responsive table-custom">
                    <table class="table table-borderless m-0 text-nowrap">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Metode Bayar</th>
                                <th>Total Pembayaran</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($riwayatTransaksi as $transaksi)
                                @php
                                    // Ambil status dan total dari detail_transaksi pertama
                                    $detail = $transaksi->detailTransaksi->first();
                                    $status = $detail->status_pembayaran ?? 'Pending';
                                    $metode = $detail->metode_pembayaran ?? '-';
                                    $total = $detail->total_pembayaran ?? 0;
                                @endphp
                                <tr>
                                    <td class="fw-semibold">#TRX-{{ str_pad($transaksi->id_transaksi, 5, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y, H:i') }}</td>
                                    <td>{{ $metode }}</td>
                                    <td class="fw-bold">Rp {{ number_format($total, 2, ',', '.') }}</td>
                                    <td>
                                        @if($status === 'Lunas')
                                            <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill">Lunas</span>
                                        @elseif($status === 'Proses')
                                            <span class="badge bg-info-subtle text-info border border-info px-3 py-2 rounded-pill">Proses</span>
                                        @else
                                            <span class="badge bg-warning-subtle text-warning border border-warning px-3 py-2 rounded-pill">Pending</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <!-- Empty State Design for Transaction History -->
                <div class="card card-custom p-5 text-center">
                    <div class="p-4">
                        <i class="bi bi-clock-history text-muted mb-3" style="font-size: 3.5rem;"></i>
                        <h4 class="fw-bold text-white mt-3">Belum Ada Riwayat Belanja</h4>
                        <p class="text-muted mx-auto" style="max-width: 400px;">Anda belum melakukan transaksi belanja apapun di BestKom. Ayo jelajahi katalog produk kami sekarang!</p>
                        <button class="btn btn-sm btn-auth rounded-pill px-4 mt-2" style="width: auto;" onclick="document.getElementById('products-tab').click();">Mulai Belanja</button>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
