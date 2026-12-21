@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-9">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold text-dark mb-0">Edit Pengguna: {{ $pengguna->name }}</h1>
            </div>
            <div class="card-body">
                @include('admin.pengguna._form')
            </div>
        </div>
    </div>
</div>
@endsection
