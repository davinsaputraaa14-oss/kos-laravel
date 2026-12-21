@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 260px);">
    <div class="w-100" style="max-width: 420px;">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 42px; height: 42px; background-color: var(--primary-soft); color: var(--primary); font-size: 1.25rem;">
                        <i class="bi bi-person-plus" aria-hidden="true"></i>
                    </span>
                    <h1 class="h4 fw-bold mb-0">Register Akun Baru</h1>
                </div>
                <p class="text-muted text-center small mb-4">Lengkapi data di bawah untuk membuat akun</p>

                <form action="{{ route('register.submit') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">Nama Lengkap</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-person-badge" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label fw-bold">Username</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-person" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                            </span>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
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

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label fw-bold">Konfirmasi Password</label>
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-lock-fill" aria-hidden="true"></i>
                            </span>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="no_hp" class="form-label fw-bold">No. HP (Opsional)</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary);">
                                <i class="bi bi-telephone" aria-hidden="true"></i>
                            </span>
                            <input type="text" class="form-control @error('no_hp') is-invalid @enderror" id="no_hp" name="no_hp" value="{{ old('no_hp') }}">
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-bold">Alamat (Opsional)</label>
                        <div class="input-group has-validation">
                            <span class="input-group-text" style="background-color: var(--bg); border-color: #dbe3e1; color: var(--primary); align-items: flex-start; padding-top: 0.75rem;">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                            </span>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" id="alamat" name="alamat" rows="2">{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>
                </form>

                <div class="text-center mt-4">
                    <small class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Login di sini</a></small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
