@extends('layouts.app')

@section('title', 'Pengajuan Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Daftar Pengajuan Sewa Saya</h1>
        <p class="text-muted mb-0">Pantau status pengajuan sewa kamar Anda.</p>
    </div>
    <a href="{{ route('katalog.index') }}" class="btn btn-primary">
        <i class="bi bi-search me-1" aria-hidden="true"></i>Cari Kamar Lain
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('user.pengajuan.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="status" class="form-label fw-bold">Filter Status</label>
                <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3 text-nowrap" style="width: 1%;">No</th>
                        <th>Kamar</th>
                        <th>Tgl Mulai</th>
                        <th>Durasi</th>
                        <th>Total Perkiraan</th>
                        <th>Status</th>
                        <th class="text-end pe-3 text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $index => $p)
                        <tr>
                            <td class="ps-3 text-nowrap">{{ $pengajuans->firstItem() + $index }}</td>
                            <td>
                                <strong>Kamar {{ $p->kamar->nomor_kamar }}</strong><br>
                                <small class="text-muted">{{ $p->kamar->tipeKamar->nama_tipe }}</small>
                            </td>
                            <td class="text-nowrap">{{ \Carbon\Carbon::parse($p->tgl_mulai)->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ $p->durasi_bulan }} Bulan</td>
                            <td class="text-nowrap">Rp {{ number_format($p->kamar->harga_bulanan * $p->durasi_bulan, 0, ',', '.') }}</td>
                            <td>
                                @if($p->status == 'pending')
                                    <span class="badge bg-warning bg-opacity-10 text-warning">Pending</span>
                                @elseif($p->status == 'disetujui')
                                    <span class="badge bg-success bg-opacity-10 text-success">Disetujui</span>
                                @elseif($p->status == 'ditolak')
                                    <span class="badge bg-danger bg-opacity-10 text-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Dibatalkan</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap" style="width: 1%;">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('user.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Detail" aria-label="Detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    @if($p->status == 'pending')
                                        <form action="{{ route('user.pengajuan.cancel', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan Pengajuan" aria-label="Batalkan Pengajuan">
                                                <i class="bi bi-x-circle" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                                Belum ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($pengajuans->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                {{ $pengajuans->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
