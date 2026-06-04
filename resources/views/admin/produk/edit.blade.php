@extends('layouts.app')

@section('title', 'Edit Produk')

@section('styles')
<style>
    .form-container {
        background-color: var(--bg-secondary);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        padding: 30px;
    }
    .form-label {
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-bottom: 6px;
    }
    .form-control {
        background-color: rgba(15, 23, 42, 0.4);
        border: 1px solid var(--border-color);
        color: #ffffff;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }
    .form-control:focus {
        background-color: rgba(15, 23, 42, 0.6);
        border-color: var(--accent-indigo);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.25);
        color: #ffffff;
    }
    .form-control::placeholder {
        color: #475569;
    }
    .form-control.is-invalid {
        border-color: #f87171;
    }
    .invalid-feedback {
        color: #f87171;
        font-size: 0.8rem;
    }
    .image-preview-box {
        width: 100%;
        max-width: 200px;
        height: 200px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        background-color: rgba(15, 23, 42, 0.4);
        position: relative;
    }
    .image-preview-box img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    .image-preview-placeholder {
        color: #475569;
        text-align: center;
        font-size: 0.875rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
</style>
@endsection

@section('content')
    <!-- Header Card -->
    <div class="gradient-header-card d-flex align-items-center justify-content-between">
        <div>
            <h2 class="fw-bold m-0 text-white">Edit Produk</h2>
            <p class="text-white-50 m-0 mt-1">Ubah rincian informasi produk komputer #{{ $produk->id_produk }}.</p>
        </div>
        <div>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Form Area -->
    <div class="form-container">
        <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                <!-- Left Column (Inputs) -->
                <div class="col-12 col-lg-8">
                    <!-- Nama Produk -->
                    <div class="mb-3">
                        <label for="nama_produk" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" 
                               name="nama_produk" 
                               id="nama_produk" 
                               class="form-control @error('nama_produk') is-invalid @enderror" 
                               placeholder="Contoh: Asus ROG Strix G15" 
                               value="{{ old('nama_produk', $produk->nama_produk) }}" 
                               required>
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <!-- Harga Satuan -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="harga_satuan" class="form-label">Harga Satuan (Rp) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   step="0.01"
                                   name="harga_satuan" 
                                   id="harga_satuan" 
                                   class="form-control @error('harga_satuan') is-invalid @enderror" 
                                   placeholder="Contoh: 15000000" 
                                   value="{{ old('harga_satuan', $produk->harga_satuan) }}" 
                                   required>
                            @error('harga_satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Stok -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="stock" class="form-label">Stok <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="stock" 
                                   id="stock" 
                                   class="form-control @error('stock') is-invalid @enderror" 
                                   placeholder="Contoh: 10" 
                                   value="{{ old('stock', $produk->stock) }}" 
                                   required>
                            @error('stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi Produk</label>
                        <textarea name="deskripsi" 
                                  id="deskripsi" 
                                  rows="5" 
                                  class="form-control @error('deskripsi') is-invalid @enderror" 
                                  placeholder="Spesifikasi laptop, kelengkapan, dll...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Right Column (Image Upload & Preview) -->
                <div class="col-12 col-lg-4 d-flex flex-column align-items-center">
                    <label class="form-label w-100 text-center text-lg-start mb-2">Gambar Produk saat ini</label>
                    
                    <!-- Preview Box showing current image -->
                    <div class="image-preview-box mb-3" id="preview-box">
                        @php
                            // Inline SVG fallback
                            $fallbackSvg = 'data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="%23475569" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"></rect><line x1="1" y1="20" x2="23" y2="20"></line><circle cx="12" cy="10" r="4"></circle></svg>';
                            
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
                        <img src="{{ $imageSrc }}" alt="preview" id="preview-img">
                    </div>

                    <!-- File Input -->
                    <div class="w-100">
                        <input type="file" 
                               name="gambar" 
                               id="gambar" 
                               class="form-control @error('gambar') is-invalid @enderror" 
                               accept="image/*">
                        <small class="text-muted d-block mt-1 text-center text-lg-start">Unggah gambar baru jika ingin mengganti. Maksimal 2MB.</small>
                        @error('gambar')
                            <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button Footer -->
            <div class="border-top border-secondary mt-4 pt-3 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary px-4 py-2 rounded-pill">Batal</a>
                <button type="submit" class="btn btn-auth px-4 py-2 rounded-pill" style="width: auto;">
                    <i class="bi bi-save me-1"></i> Perbarui Produk
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    // Live Image Preview script
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('gambar');
        const previewImg = document.getElementById('preview-img');

        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.addEventListener('load', function() {
                    previewImg.setAttribute('src', this.result);
                });
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
