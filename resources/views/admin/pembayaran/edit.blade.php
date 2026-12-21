@extends('layouts.app')

@section('title', 'Edit Pembayaran')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Detail Pembayaran</a>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold text-dark mb-0">Edit Pembayaran</h1>
            </div>
            <div class="card-body">
                @include('admin.pembayaran._form', [
                    'action' => route('admin.pembayaran.update', $pembayaran->id),
                    'method' => 'PUT',
                    'submitLabel' => 'Simpan',
                ])
            </div>
        </div>
    </div>
</div>
@endsection
