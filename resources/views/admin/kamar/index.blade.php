@extends('layouts.app')

@section('title', 'Kelola Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark">Kelola Kamar</h1>
        <p class="text-muted mb-0">Daftar seluruh kamar kos dan statusnya.</p>
    </div>
    <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary">+ Tambah Kamar</a>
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
        <form action="{{ route('admin.kamar.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari nomor atau fasilitas...">
            </div>
            <div class="col-md-3">
                <select name="tipe_kamar_id" class="form-select">
                    <option value="">Semua Tipe Kamar</option>
                    @foreach($tipeKamars as $tipe)
                        <option value="{{ $tipe->id }}" {{ request('tipe_kamar_id') == $tipe->id ? 'selected' : '' }}>
                            {{ $tipe->nama_tipe }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-primary">Filter</button>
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
                        <th style="width: 15%;">Foto</th>
                        <th style="width: 15%;">Nomor Kamar</th>
                        <th style="width: 15%;">Tipe</th>
                        <th style="width: 15%;">Harga Bulanan</th>
                        <th style="width: 15%;">Status</th>
                        <th class="text-end pe-3" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamars as $kamar)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration + ($kamars->currentPage() - 1) * $kamars->perPage() }}</td>
                            <td>
                                @if($kamar->foto)
                                    <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto" class="rounded" style="width: 60px; height: 45px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-bold">Kamar {{ $kamar->nomor_kamar }}</td>
                            <td>{{ $kamar->tipeKamar->nama_tipe }}</td>
                            <td>Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</td>
                            <td>
                                @if($kamar->status == 'tersedia')
                                    <span class="badge bg-success bg-opacity-10 text-success">Tersedia</span>
                                @elseif($kamar->status == 'terisi')
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Terisi</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning">Perbaikan</span>
                                @endif
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.kamar.show', $kamar->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($kamars->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $kamars->links() }}
        </div>
    @endif
</div>
@endsection
