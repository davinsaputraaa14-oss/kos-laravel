@extends('layouts.app')

@section('title', 'Detail Tipe Kamar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Detail Tipe Kamar</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 30%;">Nama Tipe</th>
                        <td>: {{ $tipeKamar->nama_tipe }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>: {{ $tipeKamar->deskripsi ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Jumlah Kamar Terkait</th>
                        <td>: {{ $tipeKamar->kamars()->count() }} Kamar</td>
                    </tr>
                    <tr>
                        <th>Dibuat Pada</th>
                        <td>: {{ $tipeKamar->created_at }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.tipe-kamar.index') }}" class="btn btn-outline-secondary">Kembali</a>
                    <a href="{{ route('admin.tipe-kamar.edit', $tipeKamar->id) }}" class="btn btn-outline-primary">Edit</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
