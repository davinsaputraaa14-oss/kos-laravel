@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 260px);">
    <div class="w-100" style="max-width: 420px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 42px; height: 42px; background-color: var(--primary-soft); color: var(--primary); font-size: 1.25rem;">
                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                    </span>
                    <h1 class="h4 fw-bold mb-0">Login</h1>
                </div>
                <p class="text-muted text-center small mb-4">Masuk untuk melanjutkan ke akun Anda</p>

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold">Username</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-person" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required autofocus>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">Password</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-lock" aria-hidden="true"></i>
                            </span>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat Saya</label>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Register di sini</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
