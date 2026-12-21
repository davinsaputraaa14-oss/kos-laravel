@extends('layouts.app')

@section('title', 'Pembayaran Saya')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Tagihan Pembayaran Saya</h1>
        <p class="text-muted mb-0">Unggah bukti transfer untuk setiap tagihan bulanan yang belum dibayar.</p>
    </div>
    <a href="{{ route('user.pengajuan.index') }}" class="btn btn-outline-secondary">Lihat Pengajuan Saya</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('user.pembayaran.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="status" class="form-label">Filter Status</label>
                <select name="status" id="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="belum_bayar" {{ $status === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                    <option value="menunggu_verifikasi" {{ $status === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="ditolak" {{ $status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            @if($status)
                <div class="col-md-2">
                    <a href="{{ route('user.pembayaran.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                </div>
            @endif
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
                        <th>Kamar</th>
                        <th>Bulan</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $pembayarans->firstItem() + $index }}</td>
                            <td>
                                <strong>Kamar {{ $item->pengajuan->kamar->nomor_kamar ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $item->pengajuan->kamar->tipeKamar->nama_tipe ?? '-' }}</small>
                            </td>
                            <td class="text-nowrap">{{ $item->bulan_label }}</td>
                            <td class="text-nowrap">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td>@include('partials.status-pembayaran', ['status' => $item->status])</td>
                            <td class="text-end pe-3 text-nowrap">
                                <a href="{{ route('user.pembayaran.show', $item->id) }}" class="btn btn-sm btn-info text-white">Detail</a>
                                @if(in_array($item->status, ['belum_bayar', 'ditolak'], true))
                                    <a href="{{ route('user.pembayaran.show', $item->id) }}#upload-bukti" class="btn btn-sm btn-primary">
                                        {{ $item->status === 'ditolak' ? 'Upload Ulang' : 'Upload Bukti' }}
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada tagihan pembayaran.</td>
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
