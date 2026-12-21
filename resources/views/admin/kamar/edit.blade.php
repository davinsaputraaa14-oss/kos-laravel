@extends('layouts.app')

@section('title', 'Edit Kamar')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h1 class="h5 fw-bold text-dark mb-0">Edit Kamar: Kamar {{ $kamar->nomor_kamar }}</h1>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.kamar.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="tipe_kamar_id" class="form-label fw-bold">Tipe Kamar <span class="text-danger">*</span></label>
                        <select name="tipe_kamar_id" id="tipe_kamar_id" class="form-select @error('tipe_kamar_id') is-invalid @enderror" required>
                            <option value="">Pilih Tipe Kamar</option>
                            @foreach($tipeKamars as $tipe)
                                <option value="{{ $tipe->id }}" {{ (old('tipe_kamar_id', $kamar->tipe_kamar_id) == $tipe->id) ? 'selected' : '' }}>
                                    {{ $tipe->nama_tipe }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipe_kamar_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nomor_kamar" class="form-label fw-bold">Nomor Kamar <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nomor_kamar') is-invalid @enderror" id="nomor_kamar" name="nomor_kamar" value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}" required>
                        @error('nomor_kamar')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="harga_bulanan" class="form-label fw-bold">Harga Bulanan (Rp) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" class="form-control @error('harga_bulanan') is-invalid @enderror" id="harga_bulanan" name="harga_bulanan" value="{{ old('harga_bulanan', $kamar->harga_bulanan) }}" required>
                        @error('harga_bulanan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="tersedia" {{ (old('status', $kamar->status) == 'tersedia') ? 'selected' : '' }}>Tersedia</option>
                            <option value="terisi" {{ (old('status', $kamar->status) == 'terisi') ? 'selected' : '' }}>Terisi</option>
                            <option value="perbaikan" {{ (old('status', $kamar->status) == 'perbaikan') ? 'selected' : '' }}>Perbaikan</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="fasilitas" class="form-label fw-bold">Fasilitas <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('fasilitas') is-invalid @enderror" id="fasilitas" name="fasilitas" rows="3" required>{{ old('fasilitas', $kamar->fasilitas) }}</textarea>
                        @error('fasilitas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="form-label fw-bold">Foto Kamar (Opsional)</label>
                        @if($kamar->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $kamar->foto) }}" alt="Foto Kamar" class="rounded" style="width: 120px; height: 90px; object-fit: cover;">
                                <div class="form-text">Foto saat ini</div>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">Biarkan kosong jika tidak ingin mengubah foto. Format: JPG, PNG, WEBP. Maks 2MB.</div>
                        @error('foto')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan
                        </button>
                        <a href="{{ route('admin.kamar.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
