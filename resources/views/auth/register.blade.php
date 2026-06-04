@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <h5 class="text-center mb-4 fw-semibold text-white-50">Daftar Akun Baru</h5>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <!-- Nama Lengkap Field -->
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" 
                       name="nama" 
                       id="nama" 
                       class="form-control @error('nama') is-invalid @enderror" 
                       placeholder="Nama lengkap Anda" 
                       value="{{ old('nama') }}" 
                       required>
                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Nomor Telepon Field -->
        <div class="mb-3">
            <label for="no" class="form-label">Nomor HP/Telepon</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                <input type="text" 
                       name="no" 
                       id="no" 
                       class="form-control @error('no') is-invalid @enderror" 
                       placeholder="Nomor HP aktif" 
                       value="{{ old('no') }}" 
                       required>
                @error('no')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Email Field -->
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" 
                       name="email" 
                       id="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       placeholder="nama@email.com" 
                       value="{{ old('email') }}" 
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Username Field -->
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                <input type="text" 
                       name="username" 
                       id="username" 
                       class="form-control @error('username') is-invalid @enderror" 
                       placeholder="Username unik" 
                       value="{{ old('username') }}" 
                       required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Password Field -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" 
                       name="password" 
                       id="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Minimal 6 karakter" 
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Password Confirmation Field -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input type="password" 
                       name="password_confirmation" 
                       id="password_confirmation" 
                       class="form-control" 
                       placeholder="Ulangi password" 
                       required>
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-auth">
            <i class="bi bi-person-plus-fill me-2"></i> Daftar
        </button>
    </form>

    <!-- Footer -->
    <div class="auth-footer">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk Disini</a>
    </div>
@endsection
