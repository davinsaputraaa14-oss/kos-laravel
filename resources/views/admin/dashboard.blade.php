@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Dashboard Admin</h1>
        <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}. Berikut ringkasan kos-kosan Anda.</p>
    </div>
    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-file-earmark-text me-1" aria-hidden="true"></i>Lihat Pengajuan
    </a>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-xl-4 g-3 mb-4">
    <div class="col">
        <div class="card stat-card stat-card--success h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-door-open" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Kamar Tersedia</h2>
                    <p class="stat-value">{{ $kamarPerStatus['tersedia'] }}</p>
                    <a href="{{ route('admin.kamar.index', ['status' => 'tersedia']) }}" class="btn btn-sm btn-outline-secondary stat-action">Lihat Kamar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--primary h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-person-check" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Kamar Terisi</h2>
                    <p class="stat-value">{{ $kamarPerStatus['terisi'] }}</p>
                    <a href="{{ route('admin.kamar.index', ['status' => 'terisi']) }}" class="btn btn-sm btn-outline-secondary stat-action">Lihat Kamar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--accent h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-tools" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Kamar Perbaikan</h2>
                    <p class="stat-value">{{ $kamarPerStatus['perbaikan'] }}</p>
                    <a href="{{ route('admin.kamar.index', ['status' => 'perbaikan']) }}" class="btn btn-sm btn-outline-secondary stat-action">Lihat Kamar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--muted h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-buildings" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Total Kamar</h2>
                    <p class="stat-value">{{ $totalKamar }}</p>
                    <a href="{{ route('admin.kamar.index') }}" class="btn btn-sm btn-outline-secondary stat-action">Kelola Kamar</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--accent h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Pengajuan Pending</h2>
                    <p class="stat-value">{{ $pengajuanPending }}</p>
                    <a href="{{ route('admin.pengajuan.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-secondary stat-action">Lihat Pengajuan</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--danger h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-clock-history" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Pembayaran Menunggu Verifikasi</h2>
                    <p class="stat-value">{{ $menungguVerifikasi }}</p>
                    <a href="{{ route('admin.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-sm btn-outline-secondary stat-action">Verifikasi Pembayaran</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--success h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-cash-coin" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Pemasukan Lunas Bulan Ini</h2>
                    <p class="stat-value stat-value-sm">Rp {{ number_format($pemasukanLunasBulanIni, 0, ',', '.') }}</p>
                    <a href="{{ route('admin.pembayaran.index', ['status' => 'lunas']) }}" class="btn btn-sm btn-outline-secondary stat-action">Lihat Pembayaran Lunas</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col">
        <div class="card stat-card stat-card--primary h-100">
            <div class="card-body">
                <span class="stat-icon"><i class="bi bi-people" aria-hidden="true"></i></span>
                <div class="stat-content">
                    <h2 class="stat-label">Jumlah Pengguna</h2>
                    <p class="stat-value">{{ $jumlahUser }}</p>
                    <p class="stat-meta mb-0">Penghuni: {{ $jumlahPenghuni }} &middot; Admin: {{ $jumlahUser - $jumlahPenghuni }}</p>
                    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm btn-outline-secondary stat-action">Kelola Pengguna</a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h2 class="h5 mb-0 fw-bold">
            <i class="bi bi-hourglass-split text-primary me-1" aria-hidden="true"></i>Pengajuan Pending Terbaru
        </h2>
        <a href="{{ route('admin.pengajuan.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 5%;">No</th>
                        <th>Penghuni</th>
                        <th>Kamar</th>
                        <th>Tgl Mulai</th>
                        <th>Durasi</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuanPendingTerbaru as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $index + 1 }}</td>
                            <td>
                                <strong>{{ $item->user->name ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->user->username ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>Kamar {{ $item->kamar->nomor_kamar ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->kamar->tipeKamar->nama_tipe ?? '-' }}</small>
                            </td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($item->tgl_mulai)->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $item->durasi_bulan }} Bulan</td>
                            <td class="text-nowrap">Rp {{ number_format(($item->kamar->harga_bulanan ?? 0) * $item->durasi_bulan, 0, ',', '.') }}</td>
                            <td>@include('partials.status-pengajuan', ['status' => $item->status])</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-1" aria-hidden="true"></i>
                                Tidak ada pengajuan pending saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
