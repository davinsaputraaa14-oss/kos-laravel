@extends('layouts.app')

@section('title', 'Beranda - Kost Laravel')

@section('content')
@php
    try {
        $kamarTersedia = \App\Models\Kamar::with('tipeKamar')
            ->where('status', 'tersedia')
            ->latest()
            ->take(6)
            ->get();
    } catch (\Throwable $e) {
        $kamarTersedia = collect();
    }
@endphp

<style>
    body {
        overflow-x: clip;
    }

    /* Hero */
    .home-hero {
        position: relative;
        width: 100vw;
        margin-top: -1.5rem;
        margin-right: calc(50% - 50vw);
        margin-left: calc(50% - 50vw);
        padding: 4.5rem 0 6.5rem;
        background: var(--hero-bg);
        color: var(--hero-title-text);
        overflow: hidden;
        isolation: isolate;
    }

    .home-hero::before {
        content: "";
        position: absolute;
        top: -170px;
        right: -130px;
        z-index: -1;
        width: 460px;
        height: 460px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--hero-glow-accent) 0%, transparent 68%);
    }

    .home-hero::after {
        content: "";
        position: absolute;
        bottom: -220px;
        left: -130px;
        z-index: -1;
        width: 430px;
        height: 430px;
        border-radius: 50%;
        background: radial-gradient(circle, var(--hero-glow-soft) 0%, transparent 68%);
    }

    .home-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        margin-bottom: 1.1rem;
        padding: 0.4rem 0.85rem;
        border: 1px solid var(--hero-eyebrow-border);
        border-radius: 999px;
        background: var(--hero-eyebrow-bg);
        color: var(--hero-eyebrow-text);
        font-size: 0.75rem;
        font-weight: 600;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .home-hero-eyebrow .bi {
        color: var(--hero-highlight-text);
        font-size: 0.95rem;
        line-height: 1;
    }

    .home-hero-title {
        margin: 0 0 1rem;
        color: var(--hero-title-text);
        font-size: clamp(2.1rem, 4.8vw, 3.4rem);
        font-weight: 700;
        line-height: 1.14;
        letter-spacing: -0.025em;
    }

    .home-hero-title span {
        color: var(--hero-highlight-text);
    }

    .home-hero-subtitle {
        max-width: 560px;
        margin: 0;
        color: var(--hero-subtitle-text);
        font-size: clamp(0.96rem, 1.3vw, 1.08rem);
        line-height: 1.7;
    }

    .home-hero-actions {
        margin-top: 2rem;
    }

    .home-hero .btn-lg {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.8rem 1.6rem;
        border-radius: 12px;
        font-size: 0.96rem;
        font-weight: 600;
    }

    .home-hero-btn-light {
        border: 1px solid var(--hero-btn-light-bg);
        background: var(--hero-btn-light-bg);
        color: var(--hero-btn-light-text);
        box-shadow: var(--hero-btn-shadow);
    }

    .home-hero-btn-light:hover,
    .home-hero-btn-light:focus {
        border-color: var(--hero-btn-light-hover);
        background: var(--hero-btn-light-hover);
        color: var(--hero-btn-light-text);
        box-shadow: var(--hero-btn-shadow-hover);
    }

    .home-hero-btn-ghost {
        border: 1px solid var(--hero-btn-ghost-border);
        background: var(--hero-btn-ghost-bg);
        color: var(--hero-btn-ghost-text);
    }

    .home-hero-btn-ghost:hover,
    .home-hero-btn-ghost:focus {
        border-color: var(--hero-btn-ghost-text);
        background: var(--hero-btn-ghost-hover);
        color: var(--hero-btn-ghost-text);
    }

    /* Keunggulan */
    .home-features {
        position: relative;
        z-index: 2;
        margin-top: -3.25rem;
    }

    .home-feature {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        height: 100%;
        padding: 1.4rem 1.35rem;
        border: 1px solid var(--border);
        border-radius: 14px;
        background: var(--surface);
        box-shadow: var(--shadow-soft);
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease, background-color 0.2s ease;
    }

    .home-feature:hover {
        transform: translateY(-3px);
        border-color: var(--primary-soft-border);
        box-shadow: var(--shadow-hover);
    }

    .home-feature-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: var(--primary-soft);
        color: var(--primary);
        font-size: 1.45rem;
        line-height: 1;
    }

    .home-feature-title {
        margin: 0 0 0.3rem;
        color: var(--text);
        font-size: 1.02rem;
        font-weight: 600;
        line-height: 1.35;
    }

    .home-feature-text {
        margin: 0;
        color: var(--muted);
        font-size: 0.86rem;
        line-height: 1.6;
    }

    /* Bagian kamar tersedia */
    .home-section {
        margin-top: 3.5rem;
    }

    .home-section-eyebrow {
        display: inline-block;
        margin-bottom: 0.35rem;
        color: var(--primary);
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .home-section-title {
        margin: 0;
        color: var(--text);
        font-size: clamp(1.5rem, 2.6vw, 1.95rem);
        font-weight: 700;
        letter-spacing: -0.02em;
        line-height: 1.25;
    }

    .home-section-title::after {
        content: "";
        display: block;
        width: 44px;
        height: 3px;
        margin-top: 0.6rem;
        border-radius: 999px;
        background: var(--accent);
    }

    .home-section-desc {
        margin: 0.55rem 0 0;
        color: var(--muted);
        font-size: 0.92rem;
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

    /* Empty state */
    .home-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 3rem 1.25rem;
        border: 1px dashed var(--primary-soft-border);
        border-radius: 14px;
        background: var(--surface);
        text-align: center;
    }

    .home-empty-icon {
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

    @media (max-width: 575.98px) {
        .home-hero {
            padding: 3.25rem 0 5.75rem;
        }

        .home-features {
            margin-top: -2.75rem;
        }

        .home-hero .btn-lg {
            flex: 1 1 100%;
        }
    }
</style>

<section class="home-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-9 col-xl-8">
                <span class="home-hero-eyebrow">
                    <i class="bi bi-house-heart" aria-hidden="true"></i>
                    Kost Laravel
                </span>
                <h1 class="home-hero-title">Temukan Kamar Kos Nyaman, <span>Tanpa Ribet.</span></h1>
                <p class="home-hero-subtitle">Cek kamar yang tersedia, bandingkan tipe dan harga, lalu ajukan sewa langsung dari satu tempat.</p>
                <div class="home-hero-actions d-flex flex-wrap gap-2 gap-sm-3">
                    <a href="{{ route('katalog.index') }}" class="btn btn-lg home-hero-btn-light">
                        <i class="bi bi-door-open" aria-hidden="true"></i>
                        Lihat Kamar
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-lg home-hero-btn-ghost">
                            <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                            Masuk / Daftar
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-features" aria-label="Keunggulan Kost Laravel">
    <div class="row g-3 g-lg-4">
        <div class="col-md-4">
            <div class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <i class="bi bi-shield-check"></i>
                </span>
                <div>
                    <h2 class="home-feature-title">Aman &amp; Terpercaya</h2>
                    <p class="home-feature-text">Setiap pengajuan sewa tercatat dan diverifikasi langsung oleh pengelola kos.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <i class="bi bi-wifi"></i>
                </span>
                <div>
                    <h2 class="home-feature-title">Wi-Fi Stabil</h2>
                    <p class="home-feature-text">Koneksi internet yang nyaman untuk belajar, kuliah, dan bekerja.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="home-feature">
                <span class="home-feature-icon" aria-hidden="true">
                    <i class="bi bi-wallet2"></i>
                </span>
                <div>
                    <h2 class="home-feature-title">Harga Terjangkau</h2>
                    <p class="home-feature-text">Sewa bulanan yang jelas dan transparan, tanpa biaya tersembunyi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="home-section" aria-labelledby="judul-kamar-tersedia">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="home-section-eyebrow">Pilihan Kamar</span>
            <h2 class="home-section-title" id="judul-kamar-tersedia">Kamar Tersedia</h2>
            <p class="home-section-desc">Kamar yang siap Anda tempati saat ini.</p>
        </div>
        <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary btn-sm">
            Lihat Semua Kamar
            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
        </a>
    </div>

    <div class="row">
        @forelse($kamarTersedia as $kamar)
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
                        <h3 class="room-card-number">Kamar {{ $kamar->nomor_kamar }}</h3>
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
                <div class="home-empty">
                    <span class="home-empty-icon" aria-hidden="true">
                        <i class="bi bi-door-closed"></i>
                    </span>
                    <h3 class="h6 fw-bold mb-1">Belum ada kamar tersedia</h3>
                    <p class="text-muted small mb-3">Kamar yang siap ditempati akan muncul di sini. Silakan cek katalog secara berkala.</p>
                    <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary btn-sm">Buka Katalog Kamar</a>
                </div>
            </div>
        @endforelse
    </div>
</section>
@endsection
