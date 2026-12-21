@extends('layouts.app')

@section('title', 'Kelola Tipe Kamar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Kelola Tipe Kamar</h1>
        <p class="text-muted mb-0">Atur tipe kamar beserta deskripsinya.</p>
    </div>
    <a href="{{ route('admin.tipe-kamar.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Tipe Kamar
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.tipe-kamar.index') }}" class="row g-3 align-items-end">
            <div class="col-md-10">
                <label for="search" class="form-label fw-bold">Cari</label>
                <input type="text" id="search" name="search" class="form-control" placeholder="Cari berdasarkan nama tipe atau deskripsi..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-1" aria-hidden="true"></i>Cari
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
                        <th>Nama Tipe</th>
                        <th>Deskripsi</th>
                        <th class="text-end pe-3 text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tipeKamars as $index => $item)
                        <tr>
                            <td class="ps-3 text-nowrap">{{ $tipeKamars->firstItem() + $index }}</td>
                            <td><strong>{{ $item->nama_tipe }}</strong></td>
                            <td>{{ $item->deskripsi ?: '-' }}</td>
                            <td class="text-end pe-3 text-nowrap" style="width: 1%;">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.tipe-kamar.show', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Detail" aria-label="Detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.tipe-kamar.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    <form action="{{ route('admin.tipe-kamar.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tipe kamar ini?');">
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
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-3 d-block mb-2" aria-hidden="true"></i>
                                Belum ada data
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($tipeKamars->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                {{ $tipeKamars->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
