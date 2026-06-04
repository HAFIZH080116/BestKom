@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('styles')
<style>
    .stat-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid var(--border-color);
        background-color: var(--bg-secondary);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        top: 0;
        left: 0;
        background: radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.03) 0%, rgba(255, 255, 255, 0) 60%);
        pointer-events: none;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.2);
        border-color: rgba(99, 102, 241, 0.25);
    }

    .stat-icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    /* Card accent colors */
    .accent-products { border-left: 4px solid #6366f1; }
    .accent-products .stat-icon-wrapper { background-color: rgba(99, 102, 241, 0.12); color: #818cf8; }

    .accent-transactions { border-left: 4px solid #06b6d4; }
    .accent-transactions .stat-icon-wrapper { background-color: rgba(6, 182, 212, 0.12); color: #22d3ee; }

    .accent-revenue { border-left: 4px solid #10b981; }
    .accent-revenue .stat-icon-wrapper { background-color: rgba(16, 185, 129, 0.12); color: #34d399; }

    .accent-pending { border-left: 4px solid #f59e0b; }
    .accent-pending .stat-icon-wrapper { background-color: rgba(245, 158, 11, 0.12); color: #fbbf24; }

    .accent-process { border-left: 4px solid #38bdf8; }
    .accent-process .stat-icon-wrapper { background-color: rgba(56, 189, 248, 0.12); color: #7dd3fc; }

    .accent-completed { border-left: 4px solid #14b8a6; }
    .accent-completed .stat-icon-wrapper { background-color: rgba(20, 184, 166, 0.12); color: #2dd4bf; }
</style>
@endsection

@section('content')
    <!-- Gradient Header Card -->
    <div class="gradient-header-card d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h2 class="fw-bold m-0 text-white">Ringkasan Sistem BestKom</h2>
            <p class="text-white-50 m-0 mt-1">Pantau performa penjualan produk dan aktivitas transaksi secara real-time.</p>
        </div>
        <div>
            <span class="badge bg-secondary p-2 px-3 border border-secondary text-white-50">
                <i class="bi bi-clock me-1"></i> Data diperbarui hari ini
            </span>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="row g-4">
        <!-- Total Produk -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card stat-card accent-products p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted fw-medium text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Produk</div>
                        <h2 class="fw-bold m-0">{{ number_format($totalProduk) }}</h2>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card stat-card accent-transactions p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted fw-medium text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Transaksi</div>
                        <h2 class="fw-bold m-0">{{ number_format($totalTransaksi) }}</h2>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pendapatan -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card stat-card accent-revenue p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted fw-medium text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Total Pendapatan</div>
                        <h2 class="fw-bold m-0">Rp {{ number_format($totalPendapatan, 2, ',', '.') }}</h2>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pending -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card stat-card accent-pending p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted fw-medium text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Status Pending</div>
                        <h2 class="fw-bold m-0 text-warning">{{ number_format($totalPending) }}</h2>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Proses -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card stat-card accent-process p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted fw-medium text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Status Proses</div>
                        <h2 class="fw-bold m-0 text-info">{{ number_format($totalProses) }}</h2>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Lunas -->
        <div class="col-12 col-md-6 col-lg-4">
            <div class="card stat-card accent-completed p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted fw-medium text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 0.5px;">Status Lunas</div>
                        <h2 class="fw-bold m-0 text-success">{{ number_format($totalLunas) }}</h2>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
