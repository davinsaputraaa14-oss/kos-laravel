@extends('layouts.app')

@section('title', 'Detail Pengajuan Sewa')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Pengajuan</a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Detail Pengajuan Sewa</h2>
                @include('partials.status-pengajuan', ['status' => $pengajuan->status])
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Penghuni</div>
                    <div class="col-md-8">
                        {{ $pengajuan->user->name ?? '-' }}
                        <span class="text-muted">({{ $pengajuan->user->username ?? '-' }})</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kontak</div>
                    <div class="col-md-8">
                        {{ $pengajuan->user->no_hp ?? '-' }}
                        <br><span class="text-muted">{{ $pengajuan->user->email ?? '-' }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kamar</div>
                    <div class="col-md-8">
                        Kamar {{ $pengajuan->kamar->nomor_kamar ?? '-' }}
                        ({{ $pengajuan->kamar->tipeKamar->nama_tipe ?? '-' }})
                        <br><span class="text-muted">Status kamar saat ini: {{ ucfirst($pengajuan->kamar->status ?? '-') }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Harga Bulanan</div>
                    <div class="col-md-8">Rp {{ number_format($pengajuan->kamar->harga_bulanan ?? 0, 0, ',', '.') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Mulai</div>
                    <div class="col-md-8">{{ \Carbon\Carbon::parse($pengajuan->tgl_mulai)->format('d/m/Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Durasi Sewa</div>
                    <div class="col-md-8">{{ $pengajuan->durasi_bulan }} Bulan</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Total Perkiraan</div>
                    <div class="col-md-8 text-primary fw-bold">Rp {{ number_format(($pengajuan->kamar->harga_bulanan ?? 0) * $pengajuan->durasi_bulan, 0, ',', '.') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Catatan</div>
                    <div class="col-md-8">{{ $pengajuan->catatan ?: '-' }}</div>
                </div>
                <div class="row mb-0">
                    <div class="col-md-4 fw-bold">Tanggal Pengajuan</div>
                    <div class="col-md-8">{{ $pengajuan->created_at->format('d/m/Y H:i') }}</div>
                </div>

                @if($pengajuan->status === 'pending')
                    <hr>
                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <form action="{{ route('admin.pengajuan.reject', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">Tolak</button>
                        </form>
                        <form action="{{ route('admin.pengajuan.approve', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Setujui pengajuan ini? Kamar akan ditandai terisi dan tagihan bulanan akan dibuat.');">
                            @csrf
                            <button type="submit" class="btn btn-primary">Setujui</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0">Tagihan Pembayaran</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Bulan</th>
                                <th>Jumlah</th>
                                <th class="pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengajuan->pembayarans as $pembayaran)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>{{ $pembayaran->bulan_label }}</td>
                                    <td class="text-nowrap">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</td>
                                    <td class="pe-3">@include('partials.status-pembayaran', ['status' => $pembayaran->status])</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada tagihan. Tagihan dibuat otomatis setelah pengajuan disetujui.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($pengajuan->pembayarans->isNotEmpty())
                <div class="card-footer bg-white">
                    <a href="{{ route('admin.pembayaran.index', ['search' => $pengajuan->user->name ?? '']) }}" class="btn btn-sm btn-outline-primary">Lihat Semua Pembayaran</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
