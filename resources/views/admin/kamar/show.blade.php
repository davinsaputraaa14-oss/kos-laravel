@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Kelola Kamar</a>
</div>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm border-0">
            @if($kamar->foto)
                <img src="{{ asset('storage/' . $kamar->foto) }}" class="card-img-top rounded-top" alt="Kamar {{ $kamar->nomor_kamar }}" style="height: 250px; object-fit: cover;">
            @else
                <div class="bg-light text-secondary d-flex align-items-center justify-content-center rounded-top" style="height: 250px;">
                    <span>Tidak ada foto</span>
                </div>
            @endif
            <div class="card-body">
                <h4 class="fw-bold mb-1">Kamar {{ $kamar->nomor_kamar }}</h4>
                <p class="text-primary fw-semibold mb-2">{{ $kamar->tipeKamar->nama_tipe }}</p>
                <p class="text-muted fw-bold mb-3">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} / bulan</p>
                <p class="mb-2">
                    <strong>Status:</strong>
                    @if($kamar->status == 'tersedia')
                        <span class="badge bg-success bg-opacity-10 text-success">Tersedia</span>
                    @elseif($kamar->status == 'terisi')
                        <span class="badge bg-secondary bg-opacity-10 text-secondary">Terisi</span>
                    @else
                        <span class="badge bg-warning bg-opacity-10 text-warning">Perbaikan</span>
                    @endif
                </p>
                <hr>
                <h6 class="fw-bold">Fasilitas:</h6>
                <p class="text-muted mb-0" style="white-space: pre-line;">{{ $kamar->fasilitas }}</p>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Riwayat Pengajuan Kamar Ini</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Pengaju</th>
                                <th>Tgl Mulai</th>
                                <th>Durasi</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kamar->pengajuans as $pengajuan)
                                <tr>
                                    <td class="ps-3">{{ $loop->iteration }}</td>
                                    <td>{{ $pengajuan->user->name ?? '-' }}</td>
                                    <td>{{ $pengajuan->tgl_mulai }}</td>
                                    <td>{{ $pengajuan->durasi_bulan }} bulan</td>
                                    <td>
                                        @if($pengajuan->status == 'pending')
                                            <span class="badge bg-warning bg-opacity-10 text-warning">Pending</span>
                                        @elseif($pengajuan->status == 'disetujui')
                                            <span class="badge bg-success bg-opacity-10 text-success">Disetujui</span>
                                        @elseif($pengajuan->status == 'ditolak')
                                            <span class="badge bg-danger bg-opacity-10 text-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Dibatalkan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-3 text-muted">Belum ada riwayat pengajuan untuk kamar ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
