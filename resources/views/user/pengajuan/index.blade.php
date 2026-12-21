@extends('layouts.app')

@section('title', 'Pengajuan Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Daftar Pengajuan Sewa Saya</h1>
    <a href="{{ route('katalog.index') }}" class="btn btn-primary">Cari Kamar Lain</a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('user.pengajuan.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="status" class="form-label">Filter Status</label>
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
                        <th>No</th>
                        <th>Kamar</th>
                        <th>Tgl Mulai</th>
                        <th>Durasi</th>
                        <th>Total Perkiraan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuans as $index => $p)
                        <tr>
                            <td>{{ $pengajuans->firstItem() + $index }}</td>
                            <td>
                                <strong>Kamar {{ $p->kamar->nomor_kamar }}</strong><br>
                                <small class="text-muted">{{ $p->kamar->tipeKamar->nama_tipe }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($p->tgl_mulai)->format('d/m/Y') }}</td>
                            <td>{{ $p->durasi_bulan }} Bulan</td>
                            <td>Rp {{ number_format($p->kamar->harga_bulanan * $p->durasi_bulan, 0, ',', '.') }}</td>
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
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('user.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    @if($p->status == 'pending')
                                        <form action="{{ route('user.pengajuan.cancel', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data pengajuan sewa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengajuans->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $pengajuans->links() }}
        </div>
    @endif
</div>
@endsection
