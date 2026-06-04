@extends('layouts.app')

@section('title', 'Kelola Produk')

@section('styles')
<style>
    .product-thumbnail {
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
    .product-thumbnail img {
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
    
    /* Search block */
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
    <div class="gradient-header-card d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold m-0 text-white">Manajemen Produk</h2>
            <p class="text-white-50 m-0 mt-1">Tambah, edit, dan hapus katalog produk beserta stok & gambar pendukung.</p>
        </div>
        <div>
            <a href="{{ route('admin.produk.create') }}" class="btn btn-auth rounded-pill px-4" style="width: auto;">
                <i class="bi bi-plus-circle me-2"></i> Tambah Produk Baru
            </a>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="row mb-4">
        <div class="col-12 col-md-6 col-lg-4">
            <form action="{{ route('admin.produk.index') }}" method="GET">
                <div class="input-group search-input-group">
                    <span class="input-group-text bg-transparent border-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari nama produk..." 
                           value="{{ $search }}">
                    @if(!empty($search))
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary border-0 d-flex align-items-center text-muted">
                            <i class="bi bi-x-circle-fill"></i>
                        </a>
                    @endif
                    <button class="btn btn-search ms-2" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Products Table -->
    @if($daftarProduk->count() > 0)
        <div class="table-responsive table-custom mb-3">
            <table class="table table-borderless m-0 text-nowrap">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 80px;">Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga Satuan</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th style="width: 150px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        // Menghitung indeks halaman
                        $no = ($daftarProduk->currentPage() - 1) * $daftarProduk->perPage() + 1;
                    @endphp
                    @foreach($daftarProduk as $produk)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>
                                <div class="product-thumbnail">
                                    @php
                                        // Inline SVG fallback
                                        $fallbackSvg = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="%2364748b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>';
                                        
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
                                    <img src="{{ $imageSrc }}" alt="produk">
                                </div>
                            </td>
                            <td class="fw-semibold text-wrap" style="max-width: 250px;">{{ $produk->nama_produk }}</td>
                            <td class="fw-bold text-indigo" style="color: var(--accent-indigo);">Rp {{ number_format($produk->harga_satuan, 2, ',', '.') }}</td>
                            <td>
                                @if($produk->stock <= 5)
                                    <span class="badge bg-danger-subtle text-danger border border-danger px-2.5 py-1.5 rounded">{{ $produk->stock }} (Menipis)</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success px-2.5 py-1.5 rounded">{{ $produk->stock }}</span>
                                @endif
                            </td>
                            <td class="text-wrap text-muted" style="max-width: 300px;">
                                {{ Str::limit($produk->deskripsi ?? '-', 60) }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.produk.edit', $produk->id_produk) }}" class="btn btn-sm btn-outline-primary border-primary-subtle d-flex align-items-center gap-1 rounded-pill px-3 py-1.5">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.produk.destroy', $produk->id_produk) }}" method="POST" class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-sm btn-outline-danger border-danger-subtle d-flex align-items-center gap-1 rounded-pill px-3 py-1.5 btn-delete">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="d-flex justify-content-center mt-4">
            {{ $daftarProduk->links() }}
        </div>
    @else
        <!-- Empty State Design -->
        <div class="card card-custom p-5 text-center">
            <div class="p-4">
                <i class="bi bi-box-seam text-muted mb-3" style="font-size: 4rem;"></i>
                <h4 class="fw-bold text-white mt-3">Katalog Produk Kosong</h4>
                <p class="text-muted mx-auto" style="max-width: 420px;">Belum ada produk komputer yang terdaftar di database BestKom atau kata kunci pencarian Anda tidak ditemukan.</p>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    @if(!empty($search))
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-secondary rounded-pill px-4">Tampilkan Semua</a>
                    @endif
                    <a href="{{ route('admin.produk.create') }}" class="btn btn-sm btn-auth rounded-pill px-4" style="width: auto;">Tambah Produk Pertama</a>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
<script>
    // SweetAlert2 Delete Confirmation
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.btn-delete');
        
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('.delete-form');
                
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data produk ini akan dihapus secara permanen dari sistem!",
                    icon: 'warning',
                    showCancelButton: true,
                    background: '#1e293b',
                    color: '#ffffff',
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#475569',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endsection
