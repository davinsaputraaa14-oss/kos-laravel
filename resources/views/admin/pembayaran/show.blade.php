@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Kelola Pembayaran</a>
</div>

@php
    $ekstensiBukti = $pembayaran->bukti_transfer ? \Illuminate\Support\Str::lower(pathinfo($pembayaran->bukti_transfer, PATHINFO_EXTENSION)) : null;
@endphp

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h2 class="h5 fw-bold mb-0">Detail Pembayaran</h2>
                @include('partials.status-pembayaran', ['status' => $pembayaran->status])
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Penghuni</div>
                    <div class="col-md-8">
                        {{ $pembayaran->pengajuan->user->name ?? '-' }}
                        <span class="text-muted">({{ $pembayaran->pengajuan->user->username ?? '-' }})</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Kamar</div>
                    <div class="col-md-8">
                        Kamar {{ $pembayaran->pengajuan->kamar->nomor_kamar ?? '-' }}
                        ({{ $pembayaran->pengajuan->kamar->tipeKamar->nama_tipe ?? '-' }})
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Bulan Tagihan</div>
                    <div class="col-md-8">{{ $pembayaran->bulan_label }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Jumlah</div>
                    <div class="col-md-8 text-primary fw-bold">Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Bayar</div>
                    <div class="col-md-8">{{ $pembayaran->tgl_bayar ? \Carbon\Carbon::parse($pembayaran->tgl_bayar)->format('d/m/Y') : '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Bukti Transfer</div>
                    <div class="col-md-8">
                        @if($pembayaran->bukti_transfer)
                            @if($ekstensiBukti === 'pdf')
                                <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" target="_blank" rel="noopener" class="btn btn-outline-primary">Buka Bukti Transfer (PDF)</a>
                            @else
                                <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" target="_blank" rel="noopener" class="d-inline-block">
                                    <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" alt="Bukti transfer {{ $pembayaran->pengajuan->user->name ?? '' }} {{ $pembayaran->bulan_label }}" class="img-fluid rounded border" style="max-height: 420px;">
                                </a>
                                <div class="form-text">Klik gambar untuk membuka ukuran penuh di tab baru.</div>
                            @endif
                        @else
                            <span class="text-muted">Belum ada bukti transfer.</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-0">
                    <div class="col-md-4 fw-bold">Dibuat Pada</div>
                    <div class="col-md-8">{{ $pembayaran->created_at->format('d/m/Y H:i') }}</div>
                </div>

                @if($pembayaran->status === 'menunggu_verifikasi')
                    <hr>
                    <div class="d-flex flex-wrap gap-2 justify-content-end">
                        <form action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak bukti pembayaran ini?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">Tolak</button>
                        </form>
                        <form action="{{ route('admin.pembayaran.lunas', $pembayaran->id) }}" method="POST" onsubmit="return confirm('Tandai pembayaran ini sebagai lunas?');">
                            @csrf
                            <button type="submit" class="btn btn-primary">Tandai Lunas</button>
                        </form>
                    </div>
                @endif
            </div>
            <div class="card-footer bg-white py-3">
                <a href="{{ route('admin.pembayaran.edit', $pembayaran->id) }}" class="btn btn-outline-primary">Edit Pembayaran</a>
                <form action="{{ route('admin.pembayaran.destroy', $pembayaran->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data pembayaran ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
