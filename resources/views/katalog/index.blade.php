@extends('layouts.app')

@section('title', 'Daftar Kamar Kos')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="h3 fw-bold text-dark">Daftar Kamar Kos</h1>
        <p class="text-muted">Temukan kamar kos yang nyaman dan sesuai dengan kebutuhan Anda.</p>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('katalog.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label for="search" class="form-label">Cari Nomor / Fasilitas</label>
                <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Cth: AC, VIP 01">
            </div>
            <div class="col-md-3">
                <label for="tipe_kamar_id" class="form-label">Tipe Kamar</label>
                <select name="tipe_kamar_id" id="tipe_kamar_id" class="form-select">
                    <option value="">Semua Tipe</option>
                    @foreach($tipeKamars as $tipe)
                        <option value="{{ $tipe->id }}" {{ request('tipe_kamar_id') == $tipe->id ? 'selected' : '' }}>
                            {{ $tipe->nama_tipe }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <div class="d-grid w-100">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    @forelse($kamars as $kamar)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                @if($kamar->foto)
                    <img src="{{ asset('storage/' . $kamar->foto) }}" class="card-img-top" alt="Kamar {{ $kamar->nomor_kamar }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="bg-light text-secondary d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span>Tidak ada foto</span>
                    </div>
                @endif
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0">Kamar {{ $kamar->nomor_kamar }}</h5>
                        @if($kamar->status == 'tersedia')
                            <span class="badge bg-success bg-opacity-10 text-success">Tersedia</span>
                        @elseif($kamar->status == 'terisi')
                            <span class="badge bg-secondary bg-opacity-10 text-secondary">Terisi</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning">Perbaikan</span>
                        @endif
                    </div>
                    <h6 class="text-primary mb-2">{{ $kamar->tipeKamar->nama_tipe }}</h6>
                    <p class="text-muted fw-bold mb-2">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} / bulan</p>
                    <p class="card-text text-muted small flex-grow-1">{{ Str::limit($kamar->fasilitas, 80) }}</p>
                    <div class="d-grid mt-3">
                        <a href="{{ route('katalog.show', $kamar->id) }}" class="btn btn-outline-primary btn-sm">Detail Kamar</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info text-center">
                Belum ada kamar yang tersedia atau sesuai dengan pencarian Anda.
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-center mt-4">
    {{ $kamars->links() }}
</div>
@endsection
