@extends('layouts.app')

@section('title', 'Kelola Pengajuan Sewa')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Kelola Pengajuan Sewa</h1>
        <p class="text-muted mb-0">Periksa, setujui, atau tolak pengajuan sewa dari calon penghuni.</p>
    </div>
    <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-secondary">Lihat Data Kamar</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="row g-3">
            <div class="col-md-6">
                <label for="search" class="form-label">Cari</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Nama penghuni, username, atau nomor kamar...">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="disetujui" {{ $status === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    <option value="dibatalkan" {{ $status === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                @if($search !== '' || $status)
                    <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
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
                    @forelse($pengajuans as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $pengajuans->firstItem() + $index }}</td>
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
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('admin.pengajuan.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data pengajuan sewa yang sesuai.</td>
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
