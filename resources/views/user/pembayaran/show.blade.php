@extends('layouts.app')

@section('title', 'Detail Tagihan Pembayaran')

@section('content')
<div class="mb-3">
    <a href="{{ route('user.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Pembayaran Saya</a>
</div>

@php
    $ekstensiBukti = $pembayaran->bukti_transfer ? \Illuminate\Support\Str::lower(pathinfo($pembayaran->bukti_transfer, PATHINFO_EXTENSION)) : null;
@endphp

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Detail Tagihan Pembayaran</h2>
                @include('partials.status-pembayaran', ['status' => $pembayaran->status])
            </div>
            <div class="card-body">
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
                <div class="row mb-0">
                    <div class="col-md-4 fw-bold">Bukti Transfer</div>
                    <div class="col-md-8">
                        @if($pembayaran->bukti_transfer)
                            @if($ekstensiBukti === 'pdf')
                                <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti (PDF)</a>
                            @else
                                <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" alt="Bukti transfer {{ $pembayaran->bulan_label }}" class="img-fluid rounded border" style="max-height: 240px;">
                                </a>
                            @endif
                        @else
                            <span class="text-muted">Belum ada bukti transfer.</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if(in_array($pembayaran->status, ['belum_bayar', 'ditolak'], true))
            <div class="card shadow-sm border-0" id="upload-bukti">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 fw-bold mb-0">{{ $pembayaran->status === 'ditolak' ? 'Upload Ulang Bukti Pembayaran' : 'Upload Bukti Pembayaran' }}</h2>
                </div>
                <div class="card-body">
                    @if($pembayaran->status === 'ditolak')
                        <div class="alert alert-danger" role="alert">
                            Bukti pembayaran sebelumnya ditolak oleh admin. Silakan unggah ulang bukti transfer yang benar.
                        </div>
                    @else
                        <div class="alert alert-info" role="alert">
                            Tagihan ini belum dibayar. Transfer sesuai jumlah tagihan, lalu unggah bukti pembayarannya di bawah ini.
                        </div>
                    @endif

                    <form action="{{ route('user.pembayaran.bukti', $pembayaran->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="bukti_transfer" class="form-label fw-bold">Bukti Transfer <span class="text-danger">*</span></label>
                            <input type="file" id="bukti_transfer" name="bukti_transfer" accept=".jpg,.jpeg,.png,.webp,.pdf" class="form-control @error('bukti_transfer') is-invalid @enderror" required>
                            @error('bukti_transfer')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Format JPG, JPEG, PNG, WEBP, atau PDF. Ukuran maksimal 2 MB.</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan
                            </button>
                            <a href="{{ route('user.pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        @elseif($pembayaran->status === 'menunggu_verifikasi')
            <div class="alert alert-warning" role="alert">
                Bukti pembayaran sedang menunggu verifikasi admin.
            </div>
        @elseif($pembayaran->status === 'lunas')
            <div class="alert alert-success" role="alert">
                Tagihan ini sudah lunas. Terima kasih.
            </div>
        @endif
    </div>
</div>
@endsection
