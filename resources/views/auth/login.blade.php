@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <h5 class="text-center mb-4 fw-semibold text-white-50">Silakan masuk ke akun Anda</h5>

    @if($errors->has('loginError'))
        <div class="alert alert-custom-danger d-flex align-items-center" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>
                {{ $errors->first('loginError') }}
            </div>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <!-- Username Field -->
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" 
                       name="username" 
                       id="username" 
                       class="form-control @error('username') is-invalid @enderror" 
                       placeholder="Masukkan username" 
                       value="{{ old('username') }}" 
                       required 
                       autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Password Field -->
        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" 
                       name="password" 
                       id="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Masukkan password" 
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-auth">
            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
        </button>
    </form>

    <!-- Footer -->
    <div class="auth-footer">
        Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a>
    </div>
@endsection
