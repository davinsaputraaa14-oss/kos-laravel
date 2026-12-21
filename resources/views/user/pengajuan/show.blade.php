@extends('layouts.app')

@section('title', 'Detail Pengajuan Sewa')

@section('content')
<div class="mb-3">
    <a href="{{ route('user.pengajuan.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Pengajuan</a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="mb-0 fw-bold">Detail Pengajuan Sewa</h4>
                <div>
                    @if($pengajuan->status == 'pending')
                        <span class="badge bg-warning bg-opacity-10 text-warning fs-6">Pending</span>
                    @elseif($pengajuan->status == 'disetujui')
                        <span class="badge bg-success bg-opacity-10 text-success fs-6">Disetujui</span>
                    @elseif($pengajuan->status == 'ditolak')
                        <span class="badge bg-danger bg-opacity-10 text-danger fs-6">Ditolak</span>
                    @else
                        <span class="badge bg-secondary bg-opacity-10 text-secondary fs-6">Dibatalkan</span>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Nomor Kamar</div>
                    <div class="col-md-8">Kamar {{ $pengajuan->kamar->nomor_kamar }} ({{ $pengajuan->kamar->tipeKamar->nama_tipe }})</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Harga Bulanan</div>
                    <div class="col-md-8">Rp {{ number_format($pengajuan->kamar->harga_bulanan, 0, ',', '.') }}</div>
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
                    <div class="col-md-4 fw-bold">Total Perkiraan Biaya</div>
                    <div class="col-md-8 text-primary fw-bold">Rp {{ number_format($pengajuan->kamar->harga_bulanan * $pengajuan->durasi_bulan, 0, ',', '.') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Catatan</div>
                    <div class="col-md-8">{{ $pengajuan->catatan ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Pengajuan</div>
                    <div class="col-md-8">{{ $pengajuan->created_at->format('d/m/Y H:i') }}</div>
                </div>

                @if($pengajuan->status == 'pending')
                    <hr>
                    <div class="d-flex justify-content-end">
                        <form action="{{ route('user.pengajuan.cancel', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?')">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">Batalkan Pengajuan</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
