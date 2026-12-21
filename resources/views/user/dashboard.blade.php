@extends('layouts.app')

@section('title', 'Dashboard Penghuni')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-0">Dashboard Penghuni</h1>
        <p class="text-muted mb-0">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
    <a href="{{ route('katalog.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-search me-1" aria-hidden="true"></i>Cari Kamar
    </a>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3 mb-4">
    <div class="col">
        <div class="card stat-card stat-card--primary h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-files" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Total Pengajuan</h2>
                    <p class="stat-value">{{ $stats['total'] }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--accent h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Pending</h2>
                    <p class="stat-value">{{ $stats['pending'] }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--success h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-check2-circle" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Disetujui</h2>
                    <p class="stat-value">{{ $stats['disetujui'] }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--danger h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-x-circle" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Ditolak / Dibatalkan</h2>
                    <p class="stat-value">{{ $stats['ditolak'] + $stats['dibatalkan'] }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--muted h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-receipt" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Tagihan Belum Dibayar</h2>
                    <p class="stat-value">{{ $jumlahBelumDibayar }}</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--accent h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Menunggu Verifikasi</h2>
                    <p class="stat-value">{{ $jumlahMenungguVerifikasi }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <h2 class="h5 mb-0 fw-bold">
                    <i class="bi bi-file-earmark-text text-primary me-1" aria-hidden="true"></i>Pengajuan Terbaru
                </h2>
                <a href="{{ route('user.pengajuan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Kamar</th>
                                <th>Tgl Mulai</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th class="pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPengajuans as $index => $p)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>Kamar {{ $p->kamar->nomor_kamar }}</strong><br>
                                        <small class="text-muted">{{ $p->kamar->tipeKamar->nama_tipe }}</small>
                                    </td>
                                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($p->tgl_mulai)->format('d/m/Y') }}</td>
                                    <td class="text-nowrap">{{ $p->durasi_bulan }} Bulan</td>
                                    <td>@include('partials.status-pengajuan', ['status' => $p->status])</td>
                                    <td class="pe-3">
                                        <a href="{{ route('user.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-4 d-block mb-1" aria-hidden="true"></i>
                                        Belum ada pengajuan sewa. <a href="{{ route('katalog.index') }}">Cari kamar sekarang</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <h2 class="h5 mb-0 fw-bold">
                    <i class="bi bi-receipt text-primary me-1" aria-hidden="true"></i>Tagihan Belum Dibayar
                </h2>
                <a href="{{ route('user.pembayaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Kamar</th>
                                <th>Bulan</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th class="pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tagihanBelumDibayar as $tagihan)
                                <tr>
                                    <td class="ps-3">Kamar {{ $tagihan->pengajuan->kamar->nomor_kamar ?? '-' }}</td>
                                    <td class="text-nowrap">{{ $tagihan->bulan_label }}</td>
                                    <td class="text-nowrap">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</td>
                                    <td>@include('partials.status-pembayaran', ['status' => $tagihan->status])</td>
                                    <td class="pe-3">
                                        <a href="{{ route('user.pembayaran.show', $tagihan->id) }}" class="btn btn-sm btn-primary">Bayar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-check2-circle fs-4 d-block mb-1" aria-hidden="true"></i>
                                        Tidak ada tagihan yang perlu dibayar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
