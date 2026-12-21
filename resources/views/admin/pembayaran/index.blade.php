@extends('layouts.app')

@section('title', 'Kelola Pembayaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Kelola Pembayaran</h1>
        <p class="text-muted mb-0">Verifikasi bukti transfer dan kelola tagihan pembayaran penghuni.</p>
    </div>
    <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary">+ Tambah Pembayaran</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari Penghuni</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Nama atau username penghuni...">
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar" {{ $status === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="menunggu_verifikasi" {{ $status === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="bulan" class="form-label">Bulan Tagihan</label>
                <input type="month" id="bulan" name="bulan" class="form-control" value="{{ $bulan }}">
            </div>
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
                @if($search !== '' || $status || $bulan)
                    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Bulan Tagihan</th>
                        <th>Jumlah</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $pembayarans->firstItem() + $index }}</td>
                            <td>
                                <strong>{{ $item->pengajuan->user->name ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->pengajuan->user->username ?? '-' }}</small>
                            </td>
                            <td>
                                <strong>Kamar {{ $item->pengajuan->kamar->nomor_kamar ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->pengajuan->kamar->tipeKamar->nama_tipe ?? '-' }}</small>
                            </td>
                            <td class="text-nowrap">{{ $item->bulan_label }}</td>
                            <td class="text-nowrap">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td class="text-nowrap">
                                @if($item->bukti_transfer)
                                    <a href="{{ asset('storage/' . $item->bukti_transfer) }}" target="_blank" rel="noopener">Lihat Bukti</a>
                                @else
                                    <span class="text-muted">Tidak ada</span>
                                @endif
                            </td>
                            <td>@include('partials.status-pembayaran', ['status' => $item->status])</td>
                            <td class="text-end pe-3 text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.pembayaran.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    <a href="{{ route('admin.pembayaran.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.pembayaran.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Belum ada data pembayaran yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pembayarans->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $pembayarans->links() }}
        </div>
    @endif
</div>
@endsection
