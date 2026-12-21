@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">Detail Pengguna</h5>
                @if($pengguna->role === 'admin')
                    <span class="badge bg-primary bg-opacity-10 text-primary">Admin</span>
                @else
                    <span class="badge bg-secondary bg-opacity-10 text-secondary">User</span>
                @endif
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width: 25%;">Nama Lengkap</th>
                        <td>: {{ $pengguna->name }}</td>
                    </tr>
                    <tr>
                        <th>Username</th>
                        <td>: {{ $pengguna->username }}</td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>: {{ $pengguna->email }}</td>
                    </tr>
                    <tr>
                        <th>Role</th>
                        <td>: {{ $pengguna->role === 'admin' ? 'Admin' : 'User' }}</td>
                    </tr>
                    <tr>
                        <th>No. HP</th>
                        <td>: {{ $pengguna->no_hp ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $pengguna->alamat ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Terdaftar Pada</th>
                        <td>: {{ $pengguna->created_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.pengguna.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    <a href="{{ route('admin.pengguna.edit', $pengguna->id) }}" class="btn btn-outline-primary">Edit</a>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h2 class="h5 mb-0 fw-bold">Pengajuan Sewa Pengguna ({{ $pengguna->pengajuans->count() }})</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 5%;">No</th>
                                <th>Kamar</th>
                                <th>Tgl Mulai</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pengguna->pengajuans as $index => $p)
                                <tr>
                                    <td class="ps-3">{{ $index + 1 }}</td>
                                    <td>
                                        <strong>Kamar {{ $p->kamar->nomor_kamar ?? '-' }}</strong><br>
                                        <small class="text-muted">{{ $p->kamar->tipeKamar->nama_tipe ?? '-' }}</small>
                                    </td>
                                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($p->tgl_mulai)->format('d/m/Y') }}</td>
                                    <td class="text-nowrap">{{ $p->durasi_bulan }} Bulan</td>
                                    <td>@include('partials.status-pengajuan', ['status' => $p->status])</td>
                                    <td class="text-end pe-3">
                                        <a href="{{ route('admin.pengajuan.show', $p->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">Pengguna ini belum memiliki pengajuan sewa.</td>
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
