@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Dashboard Admin</h1>
        <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}. Berikut ringkasan kos-kosan Anda.</p>
    </div>
    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-primary">Lihat Pengajuan</a>
</div>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Kamar Tersedia</h2>
                <p class="display-6 fw-bold mb-2">{{ $kamarPerStatus['tersedia'] }}</p>
                <a href="{{ route('admin.kamar.index', ['status' => 'tersedia']) }}" class="btn btn-sm btn-light">Lihat Kamar</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Kamar Terisi</h2>
                <p class="display-6 fw-bold mb-2">{{ $kamarPerStatus['terisi'] }}</p>
                <a href="{{ route('admin.kamar.index', ['status' => 'terisi']) }}" class="btn btn-sm btn-light">Lihat Kamar</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-warning text-dark h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Kamar Perbaikan</h2>
                <p class="display-6 fw-bold mb-2">{{ $kamarPerStatus['perbaikan'] }}</p>
                <a href="{{ route('admin.kamar.index', ['status' => 'perbaikan']) }}" class="btn btn-sm btn-dark">Lihat Kamar</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-dark text-white h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Total Kamar</h2>
                <p class="display-6 fw-bold mb-2">{{ $totalKamar }}</p>
                <a href="{{ route('admin.kamar.index') }}" class="btn btn-sm btn-light">Kelola Kamar</a>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-warning text-dark h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Pengajuan Pending</h2>
                <p class="display-6 fw-bold mb-2">{{ $pengajuanPending }}</p>
                <a href="{{ route('admin.pengajuan.index', ['status' => 'pending']) }}" class="btn btn-sm btn-dark">Lihat Pengajuan</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-secondary text-white h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Pembayaran Menunggu Verifikasi</h2>
                <p class="display-6 fw-bold mb-2">{{ $menungguVerifikasi }}</p>
                <a href="{{ route('admin.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-sm btn-light">Verifikasi Pembayaran</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Pemasukan Lunas Bulan Ini</h2>
                <p class="h4 fw-bold mb-2">Rp {{ number_format($pemasukanLunasBulanIni, 0, ',', '.') }}</p>
                <a href="{{ route('admin.pembayaran.index', ['status' => 'lunas']) }}" class="btn btn-sm btn-light">Lihat Pembayaran Lunas</a>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm bg-info text-dark h-100">
            <div class="card-body">
                <h2 class="h6 card-title">Jumlah Pengguna</h2>
                <p class="display-6 fw-bold mb-1">{{ $jumlahUser }}</p>
                <p class="small mb-2">Penghuni: {{ $jumlahPenghuni }} &middot; Admin: {{ $jumlahUser - $jumlahPenghuni }}</p>
                <a href="{{ route('admin.pengguna.index') }}" class="btn btn-sm btn-dark">Kelola Pengguna</a>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h2 class="h5 mb-0 fw-bold">Pengajuan Pending Terbaru</h2>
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
                                <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada pengajuan pending saat ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
