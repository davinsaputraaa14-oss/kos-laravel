@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
@php
    $fasilitasList = collect(preg_split('/[\r\n,]+/', (string) $kamar->fasilitas))
        ->map(fn ($item) => trim($item))
        ->filter()
        ->values();
@endphp

<style>
    .detail-back {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        font-weight: 500;
    }

    /* Foto besar */
    .detail-media-card {
        overflow: hidden;
        border-radius: 16px;
        background: var(--surface);
    }

    .detail-media-card:hover,
    .detail-info:hover {
        transform: none;
        box-shadow: var(--shadow-soft) !important;
    }

    .detail-photo {
        display: block;
        width: 100%;
        aspect-ratio: 4 / 3;
        object-fit: cover;
        object-position: center;
    }

    .detail-photo-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 0.65rem;
        width: 100%;
        aspect-ratio: 4 / 3;
        background: var(--placeholder-bg);
        color: var(--placeholder-icon);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .detail-photo-placeholder .bi {
        font-size: 3.4rem;
        line-height: 1;
    }

    @media (min-width: 992px) {
        .detail-media-card {
            height: 100%;
        }

        .detail-media-card .detail-photo,
        .detail-media-card .detail-photo-placeholder {
            height: 100%;
            min-height: 460px;
            aspect-ratio: auto;
        }
    }

    /* Informasi kamar */
    .detail-info {
        overflow: hidden;
        border-radius: 16px;
    }

    .detail-eyebrow {
        display: block;
        margin-bottom: 0.2rem;
        color: var(--muted);
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .detail-title {
        margin: 0;
        color: var(--text);
        font-size: clamp(1.45rem, 2.4vw, 1.8rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }

    .detail-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        flex-shrink: 0;
        padding: 0.45rem 0.8rem;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 600;
        line-height: 1;
        white-space: nowrap;
    }

    .detail-badge::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: currentColor;
    }

    .detail-badge--tersedia {
        background: var(--primary);
        color: var(--on-primary);
    }

    .detail-badge--terisi {
        background: var(--badge-terisi-bg);
        color: var(--badge-terisi-text);
    }

    .detail-badge--perbaikan {
        background: var(--accent);
        color: var(--on-accent);
    }

    .detail-type {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        margin: 0.7rem 0 0;
        padding: 0.3rem 0.75rem;
        border-radius: 999px;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 0.82rem;
        font-weight: 600;
    }

    .detail-price-box {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 1.1rem;
        padding: 0.95rem 1.1rem;
        border: 1px solid var(--primary-chip-border);
        border-radius: 12px;
        background: var(--primary-chip-bg);
    }

    .detail-price {
        color: var(--primary);
        font-size: clamp(1.55rem, 2.8vw, 1.95rem);
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
    }

    .detail-price-unit {
        color: var(--muted);
        font-size: 0.9rem;
        font-weight: 500;
    }

    .detail-divider {
        margin: 1.35rem 0;
        border: 0;
        border-top: 1px solid var(--border);
        opacity: 1;
    }

    .detail-section-title {
        margin: 0 0 0.5rem;
        color: var(--text);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .detail-description {
        margin: 0 0 1.25rem;
        color: var(--muted);
        font-size: 0.875rem;
        line-height: 1.65;
    }

    .detail-facilities {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 0.5rem;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .detail-facilities li {
        display: flex;
        align-items: flex-start;
        gap: 0.45rem;
        padding: 0.5rem 0.65rem;
        border: 1px solid var(--primary-chip-border);
        border-radius: 10px;
        background: var(--primary-chip-bg);
        color: var(--primary-chip-text);
        font-size: 0.82rem;
        font-weight: 500;
        line-height: 1.45;
    }

    .detail-facilities .bi {
        flex-shrink: 0;
        margin-top: 0.05rem;
        color: var(--primary);
        font-size: 0.92rem;
    }

    /* Ajukan sewa */
    .detail-action {
        margin-top: 1.5rem;
        padding-top: 1.35rem;
        border-top: 1px solid var(--border);
    }

    .detail-action .btn-lg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.85rem 1.25rem;
        border-radius: 12px;
        font-size: 1rem;
        font-weight: 600;
    }

    .detail-action .btn-primary.btn-lg {
        box-shadow: var(--shadow-btn-primary-lg);
    }

    .detail-action .btn-primary.btn-lg:hover {
        box-shadow: var(--shadow-btn-primary-lg-hover);
    }

    .detail-action .alert {
        margin-bottom: 0;
        font-size: 0.875rem;
        font-weight: 500;
        text-align: left;
    }
</style>

<div class="mb-3">
    <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm detail-back">
        <i class="bi bi-arrow-left" aria-hidden="true"></i>
        Kembali ke Daftar Kamar
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card detail-media-card border-0">
            @if($kamar->foto)
                <img src="{{ asset('storage/' . $kamar->foto) }}" class="detail-photo" alt="Foto Kamar {{ $kamar->nomor_kamar }}">
            @else
                <div class="detail-photo-placeholder" role="img" aria-label="Belum ada foto Kamar {{ $kamar->nomor_kamar }}">
                    <i class="bi bi-image" aria-hidden="true"></i>
                    <span>Belum ada foto kamar</span>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card detail-info h-100 border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start gap-3">
                    <div>
                        <span class="detail-eyebrow">Kamar</span>
                        <h1 class="detail-title">Kamar {{ $kamar->nomor_kamar }}</h1>
                    </div>
                    @if($kamar->status == 'tersedia')
                        <span class="detail-badge detail-badge--tersedia">Tersedia</span>
                    @elseif($kamar->status == 'terisi')
                        <span class="detail-badge detail-badge--terisi">Terisi</span>
                    @else
                        <span class="detail-badge detail-badge--perbaikan">Perbaikan</span>
                    @endif
                </div>

                <p class="detail-type">
                    <i class="bi bi-door-closed" aria-hidden="true"></i>
                    {{ $kamar->tipeKamar->nama_tipe }}
                </p>

                <div class="detail-price-box">
                    <span class="detail-price">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</span>
                    <span class="detail-price-unit">/ bulan</span>
                </div>

                <hr class="detail-divider">

                <h2 class="detail-section-title">Deskripsi Tipe Kamar</h2>
                <p class="detail-description">{{ $kamar->tipeKamar->deskripsi }}</p>

                <h2 class="detail-section-title">Fasilitas Kamar</h2>
                @if($fasilitasList->isNotEmpty())
                    <ul class="detail-facilities">
                        @foreach($fasilitasList as $fasilitas)
                            <li>
                                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                                <span>{{ $fasilitas }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="detail-description mb-0">Belum ada informasi fasilitas untuk kamar ini.</p>
                @endif

                <div class="detail-action">
                    @auth
                        @if(auth()->user()->role === 'user')
                            @if($kamar->status === 'tersedia')
                                <div class="d-grid">
                                    <a href="{{ route('user.pengajuan.create', ['kamar' => $kamar->id]) }}" class="btn btn-primary btn-lg">
                                        <i class="bi bi-check2-circle" aria-hidden="true"></i>
                                        Ajukan Sewa
                                    </a>
                                </div>
                            @else
                                <div class="alert alert-warning text-center mb-0">
                                    <i class="bi bi-clock-history" aria-hidden="true"></i>
                                    <span>Kamar ini sedang tidak tersedia untuk disewa.</span>
                                </div>
                            @endif
                        @else
                            <div class="alert alert-secondary text-center mb-0">
                                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                                <span>Akun Administrator tidak dapat melakukan pengajuan sewa.</span>
                            </div>
                        @endif
                    @else
                        <div class="d-grid">
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                Login untuk Ajukan Sewa
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
