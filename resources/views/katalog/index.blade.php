@extends('layouts.app')

@section('title', 'Daftar Kamar Kos')

@section('content')
<style>
    /* Judul halaman */
    .katalog-eyebrow {
        display: inline-block;
        margin-bottom: 0.35rem;
        color: var(--primary);
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .katalog-title {
        margin: 0 0 0.4rem;
        color: var(--text);
        font-size: clamp(1.7rem, 3vw, 2.2rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }

    .katalog-subtitle {
        margin: 0;
        color: var(--muted);
        font-size: 0.94rem;
    }

    /* Panel filter */
    .katalog-filter:hover {
        transform: none;
        box-shadow: var(--shadow-soft) !important;
    }

    .katalog-filter .form-label {
        color: var(--label-color);
        font-size: 0.82rem;
        font-weight: 500;
    }

    .katalog-count {
        color: var(--muted);
        font-size: 0.86rem;
    }

    .katalog-count strong {
        color: var(--text);
        font-weight: 600;
    }

    /* Kartu kamar */
    .room-card {
        overflow: hidden;
        border-radius: 14px;
    }

    .room-card:hover {
        transform: translateY(-4px);
        border-color: var(--primary-soft-border) !important;
        box-shadow: var(--shadow-card-strong) !important;
    }

    .room-card-media {
        position: relative;
        height: 200px;
        overflow: hidden;
        background: var(--placeholder-media-bg);
    }

    .room-card-img {
        display: block;
        width: 100%;
        height: 200px;
        object-fit: cover;
        object-position: center;
        transition: transform 0.35s ease;
    }

    .room-card:hover .room-card-img {
        transform: scale(1.04);
    }

    .room-card-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 200px;
        background: var(--placeholder-bg);
        color: var(--placeholder-icon);
        font-size: 2.6rem;
        line-height: 1;
    }

    .room-card-badge {
        position: absolute;
        top: 0.75rem;
        left: 0.75rem;
        z-index: 1;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.7rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        line-height: 1;
        letter-spacing: 0.02em;
        box-shadow: var(--shadow-badge);
    }

    .room-card-badge::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: currentColor;
    }

    .room-card-badge--tersedia {
        background: var(--primary);
        color: var(--on-primary);
    }

    .room-card-badge--terisi {
        background: var(--badge-terisi-bg);
        color: var(--badge-terisi-text);
    }

    .room-card-badge--perbaikan {
        background: var(--accent);
        color: var(--on-accent);
    }

    .room-card .card-body {
        display: flex;
        flex-direction: column;
        padding: 1.1rem 1.25rem 1.25rem;
    }

    .room-card-number {
        margin: 0 0 0.4rem;
        color: var(--text);
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.3;
    }

    .room-card-type {
        align-self: flex-start;
        margin: 0 0 0.9rem;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .room-card-price {
        margin: 0 0 1rem;
        color: var(--primary);
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.3;
        letter-spacing: -0.01em;
    }

    .room-card-price span {
        color: var(--muted);
        font-size: 0.82rem;
        font-weight: 500;
        letter-spacing: 0;
    }

    .room-card .btn {
        font-weight: 600;
    }

    /* Hasil kosong */
    .katalog-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 3rem 1.25rem;
        border: 1px dashed var(--primary-soft-border);
        border-radius: 14px;
        background: var(--surface);
        text-align: center;
    }

    .katalog-empty-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        margin-bottom: 0.9rem;
        border-radius: 50%;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 1.6rem;
        line-height: 1;
    }
</style>

<div class="mb-4">
    <span class="katalog-eyebrow">Katalog Kamar</span>
    <h1 class="katalog-title">Daftar Kamar Kos</h1>
    <p class="katalog-subtitle">Temukan kamar kos yang nyaman dan sesuai dengan kebutuhan Anda.</p>
</div>

<div class="card katalog-filter border-0 mb-4">
    <div class="card-body p-3 p-lg-4">
        <form action="{{ route('katalog.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-lg-4 col-md-6">
                <label for="search" class="form-label fw-bold">Cari Nomor / Fasilitas</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cth: AC, VIP 01">
            </div>
            <div class="col-lg-3 col-md-6">
                <label for="tipe_kamar_id" class="form-label fw-bold">Tipe Kamar</label>
                <select name="tipe_kamar_id" id="tipe_kamar_id" class="form-select">
                    <option value="">Semua Tipe</option>
                    @foreach($tipeKamars as $tipe)
                        <option value="{{ $tipe->id }}" {{ request('tipe_kamar_id') == $tipe->id ? 'selected' : '' }}>
                            {{ $tipe->nama_tipe }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-6">
                <label for="status" class="form-label fw-bold">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                        Filter
                    </button>
                    @if(request()->filled('search') || request()->filled('tipe_kamar_id') || request()->filled('status'))
                        <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="katalog-count mb-0">
        Menampilkan <strong>{{ $kamars->count() }}</strong> dari <strong>{{ $kamars->total() }}</strong> kamar
    </p>
</div>

<div class="row">
    @forelse($kamars as $kamar)
        <div class="col-sm-6 col-lg-4 mb-4">
            <article class="card room-card h-100 border-0">
                <div class="room-card-media">
                    @if($kamar->foto)
                        <img src="{{ asset('storage/' . $kamar->foto) }}" class="room-card-img" alt="Foto Kamar {{ $kamar->nomor_kamar }}">
                    @else
                        <div class="room-card-placeholder" role="img" aria-label="Belum ada foto Kamar {{ $kamar->nomor_kamar }}">
                            <i class="bi bi-image" aria-hidden="true"></i>
                        </div>
                    @endif
                    @if($kamar->status == 'tersedia')
                        <span class="room-card-badge room-card-badge--tersedia">Tersedia</span>
                    @elseif($kamar->status == 'terisi')
                        <span class="room-card-badge room-card-badge--terisi">Terisi</span>
                    @else
                        <span class="room-card-badge room-card-badge--perbaikan">Perbaikan</span>
                    @endif
                </div>
                <div class="card-body">
                    <h2 class="room-card-number">Kamar {{ $kamar->nomor_kamar }}</h2>
                    <p class="room-card-type">{{ $kamar->tipeKamar->nama_tipe }}</p>
                    <p class="room-card-price">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} <span>/ bulan</span></p>
                    <div class="d-grid mt-auto">
                        <a href="{{ route('katalog.show', $kamar->id) }}" class="btn btn-primary w-100">Lihat Detail</a>
                    </div>
                </div>
            </article>
        </div>
    @empty
        <div class="col-12">
            <div class="katalog-empty">
                <span class="katalog-empty-icon" aria-hidden="true">
                    <i class="bi bi-search"></i>
                </span>
                <h2 class="h6 fw-bold mb-1">Kamar tidak ditemukan</h2>
                <p class="text-muted small mb-3">Belum ada kamar yang tersedia atau sesuai dengan pencarian Anda.</p>
                <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary btn-sm">Tampilkan Semua Kamar</a>
            </div>
        </div>
    @endforelse
</div>

@if($kamars->hasPages())
    <div class="d-flex justify-content-center mt-3">
        {{ $kamars->links() }}
    </div>
@endif
@endsection
