@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Kelola Pengguna</h1>
        <p class="text-muted mb-0">Kelola akun admin dan penghuni aplikasi kos-kosan.</p>
    </div>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Tambah Pengguna
    </a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label fw-bold">Cari</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Nama, username, atau email...">
            </div>
            <div class="col-md-3">
                <label for="role" class="form-label fw-bold">Role</label>
                <select id="role" name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ $role === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">
                    <i class="bi bi-funnel me-1" aria-hidden="true"></i>Filter
                </button>
                @if($search !== '' || $role)
                    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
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
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th class="text-end pe-3 text-nowrap" style="width: 1%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penggunas as $index => $item)
                        <tr>
                            <td class="ps-3 text-nowrap">{{ $penggunas->firstItem() + $index }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->username }}</td>
                            <td>{{ $item->email }}</td>
                            <td class="text-nowrap">{{ $item->no_hp ?: '-' }}</td>
                            <td>
                                @if($item->role === 'admin')
                                    <span class="badge bg-primary bg-opacity-10 text-primary">Admin</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">User</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap" style="width: 1%;">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.pengguna.show', $item->id) }}" class="btn btn-sm btn-outline-primary" title="Detail" aria-label="Detail">
                                        <i class="bi bi-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.pengguna.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit" aria-label="Edit">
                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                    </a>
                                    @if($item->id !== Auth::id())
                                        <form action="{{ route('admin.pengguna.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary align-self-center">Akun Anda</span>
                                    @endif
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
        @if($penggunas->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                {{ $penggunas->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
