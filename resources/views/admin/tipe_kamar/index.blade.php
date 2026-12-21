@extends('layouts.app')

@section('title', 'Kelola Tipe Kamar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Tipe Kamar</h2>
    <a href="{{ route('admin.tipe-kamar.create') }}" class="btn btn-primary">Tambah Tipe Kamar</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.tipe-kamar.index') }}" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama tipe atau deskripsi..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-outline-primary">Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th class="text-nowrap" style="width: 1%;">No</th>
                        <th>Nama Tipe</th>
                        <th>Deskripsi</th>
                        <th class="text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tipeKamars as $index => $item)
                        <tr>
                            <td class="align-middle text-nowrap">{{ $tipeKamars->firstItem() + $index }}</td>
                            <td class="align-middle"><strong>{{ $item->nama_tipe }}</strong></td>
                            <td class="align-middle">{{ $item->deskripsi ?: '-' }}</td>
                            <td class="align-middle text-nowrap">
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.tipe-kamar.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.tipe-kamar.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus tipe kamar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">Belum ada data tipe kamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $tipeKamars->withQueryString()->links() }}
        </div>
    </div>
</div>
@endsection
