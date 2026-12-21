@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar)

@section('content')
<div class="mb-3">
    <a href="{{ route('katalog.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Daftar Kamar</a>
</div>

<div class="row">
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm border-0">
            @if($kamar->foto)
                <img src="{{ asset('storage/' . $kamar->foto) }}" class="card-img-top rounded" alt="Kamar {{ $kamar->nomor_kamar }}" style="max-height: 400px; object-fit: cover;">
            @else
                <div class="bg-light text-secondary d-flex align-items-center justify-content-center rounded" style="height: 350px;">
                    <span class="fs-5">Tidak ada foto</span>
                </div>
            @endif
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h2 class="h4 fw-bold mb-0">Kamar {{ $kamar->nomor_kamar }}</h2>
                    @if($kamar->status == 'tersedia')
                        <span class="badge bg-success bg-opacity-10 text-success fs-6">Tersedia</span>
                    @elseif($kamar->status == 'terisi')
                        <span class="badge bg-secondary bg-opacity-10 text-secondary fs-6">Terisi</span>
                    @else
                        <span class="badge bg-warning bg-opacity-10 text-warning fs-6">Perbaikan</span>
                    @endif
                </div>

                <h5 class="text-primary mb-3">{{ $kamar->tipeKamar->nama_tipe }}</h5>
                <h3 class="text-dark fw-bold mb-4">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} <span class="fs-6 text-muted fw-normal">/ bulan</span></h3>

                <hr>

                <h6 class="fw-bold mb-2">Deskripsi Tipe Kamar:</h6>
                <p class="text-muted mb-3">{{ $kamar->tipeKamar->deskripsi }}</p>

                <h6 class="fw-bold mb-2">Fasilitas Kamar:</h6>
                <p class="text-muted mb-4" style="white-space: pre-line;">{{ $kamar->fasilitas }}</p>

                @auth
                    @if(auth()->user()->role === 'user')
                        @if($kamar->status === 'tersedia')
                            <div class="d-grid">
                                <a href="{{ route('user.pengajuan.create', ['kamar' => $kamar->id]) }}" class="btn btn-primary btn-lg">Ajukan Sewa</a>
                            </div>
                        @else
                            <div class="alert alert-warning text-center mb-0">
                                Kamar ini sedang tidak tersedia untuk disewa.
                            </div>
                        @endif
                    @else
                        <div class="alert alert-secondary text-center mb-0">
                            Akun Administrator tidak dapat melakukan pengajuan sewa.
                        </div>
                    @endif
                @else
                    <div class="d-grid">
                        <a href="{{ route('login') }}" class="btn btn-outline-primary">Login untuk Ajukan Sewa</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
