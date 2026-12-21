@extends('layouts.app')

@section('title', 'Tambah Pembayaran')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Kelola Pembayaran</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold mb-0">Tambah Pembayaran Manual</h1>
            </div>
            <div class="card-body">
                @include('admin.pembayaran._form', [
                    'action' => route('admin.pembayaran.store'),
                    'method' => 'POST',
                    'submitLabel' => 'Simpan Pembayaran',
                    'pembayaran' => null,
                ])
            </div>
        </div>
    </div>
</div>
@endsection
