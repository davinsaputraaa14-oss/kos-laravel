@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold text-dark mb-0">Kelola Pengguna</h1>
        <p class="text-muted mb-0">Kelola akun admin dan penghuni aplikasi kos-kosan.</p>
    </div>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary">+ Tambah Pengguna</a>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pengguna.index') }}" class="row g-3">
            <div class="col-md-6">
                <label for="search" class="form-label">Cari</label>
                <input type="text" id="search" name="search" class="form-control" value="{{ $search }}" placeholder="Nama, username, atau email...">
            </div>
            <div class="col-md-3">
                <label for="role" class="form-label">Role</label>
                <select id="role" name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="user" {{ $role === 'user' ? 'selected' : '' }}>User</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Filter</button>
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
                        <th class="ps-3" style="width: 5%;">No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penggunas as $index => $item)
                        <tr>
                            <td class="ps-3">{{ $penggunas->firstItem() + $index }}</td>
                            <td><strong>{{ $item->name }}</strong></td>
                            <td>{{ $item->username }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->no_hp ?: '-' }}</td>
                            <td>
                                @if($item->role === 'admin')
                                    <span class="badge bg-primary bg-opacity-10 text-primary">Admin</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">User</span>
                                @endif
                            </td>
                            <td class="text-end pe-3 text-nowrap">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.pengguna.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    <a href="{{ route('admin.pengguna.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    @if($item->id !== Auth::id())
                                        <form action="{{ route('admin.pengguna.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                        </form>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary align-self-center">Akun Anda</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data pengguna yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($penggunas->hasPages())
        <div class="card-footer bg-white py-3">
            {{ $penggunas->links() }}
        </div>
    @endif
</div>
@endsection
