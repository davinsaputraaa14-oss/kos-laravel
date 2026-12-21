@extends('layouts.app')

@section('title', 'Kelola Kamar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Kelola Kamar</h1>
        <p class="text-muted mb-0">Daftar seluruh kamar kos dan statusnya.</p>
    </div>
    <a href="{{ route('admin.kamar.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Kamar
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form action="{{ route('admin.kamar.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="search" class="form-label fw-bold">Cari</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Cari nomor atau fasilitas...">
            </div>
            <div class="col-md-3">
                <label for="tipe_kamar_id" class="form-label fw-bold">Tipe Kamar</label>
                <select name="tipe_kamar_id" id="tipe_kamar_id" class="form-select">
                    <option value="">Semua Tipe Kamar</option>
                    @foreach($tipeKamars as $tipe)
                        <option value="{{ $tipe->id }}" {{ request('tipe_kamar_id') == $tipe->id ? 'selected' : '' }}>
                            {{ $tipe->nama_tipe }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label fw-bold">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ request('status') == 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ request('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1" aria-hidden="true"></i>Filter
                </button>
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
                        <th class="ps-3 text-nowrap" style="width: 1%;">No</th>
                        <th>Foto</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe</th>
                        <th>Harga Bulanan</th>
                        <th>Status</th>
                        <th class="text-end pe-3 text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamars as $kamar)
                        <tr>
                            <td class="ps-3 text-nowrap">{{ $loop->iteration + ($kamars->currentPage() - 1) * $kamars->perPage() }}</td>
                            <td>
                                @if($kamar->foto)
                                    <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto" class="rounded" style="width: 60px; height: 45px; object-fit: cover;">
                                @else
                                    <span class="text-muted small">Tidak ada</span>
                                @endif
                            </td>
                            <td class="fw-bold">Kamar {{ $kamar->nomor_kamar }}</td>
                            <td>{{ $kamar->tipeKamar->nama_tipe }}</td>
                            <td class="text-nowrap">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</td>
                            <td>
                                @if($kamar->status == 'tersedia')
                                    <span class="badge bg-success bg-opacity-10 text-success">Tersedia</span>
                                @elseif($kamar->status == 'terisi')
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Terisi</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning">Perbaikan</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap" style="width: 1%;">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.kamar.show', $kamar->id) }}" class="btn btn-sm btn-outline-primary" title="Detail" aria-label="Detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.kamar.edit', $kamar->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.kamar.destroy', $kamar->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kamar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus">
                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                                Belum ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($kamars->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                {{ $kamars->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
