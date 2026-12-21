@extends('layouts.app')

@section('title', 'Form Pengajuan Sewa Kamar ' . $kamar->nomor_kamar)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="mb-3">
            <a href="{{ route('katalog.show', $kamar->id) }}" class="btn btn-outline-secondary btn-sm">&larr; Kembali ke Detail Kamar</a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill" aria-hidden="true"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0 fw-bold">Formulir Pengajuan Sewa Kamar</h4>
            </div>
            <div class="card-body">
                <div class="alert alert-light border mb-4">
                    <h5 class="fw-bold mb-1">Kamar {{ $kamar->nomor_kamar }} ({{ $kamar->tipeKamar->nama_tipe }})</h5>
                    <p class="text-muted mb-0">Harga: <strong>Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }} / bulan</strong></p>
                </div>

                <form action="{{ route('user.pengajuan.store', $kamar->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="tgl_mulai" class="form-label fw-bold">Tanggal Mulai Sewa <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tgl_mulai') is-invalid @enderror" id="tgl_mulai" name="tgl_mulai" value="{{ old('tgl_mulai', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" required>
                        @error('tgl_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="durasi_bulan" class="form-label fw-bold">Durasi Sewa (Bulan) <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('durasi_bulan') is-invalid @enderror" id="durasi_bulan" name="durasi_bulan" value="{{ old('durasi_bulan', 1) }}" min="1" max="12" required oninput="hitungTotal()">
                        @error('durasi_bulan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Pilih durasi antara 1 sampai 12 bulan.</div>
                    </div>

                    <div class="mb-4">
                        <div class="p-3 bg-body-tertiary rounded">
                            <span class="text-muted">Perkiraan Total Biaya:</span>
                            <h3 class="text-primary fw-bold mb-0" id="total_biaya">Rp {{ number_format($kamar->harga_bulanan, 0, ',', '.') }}</h3>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="catatan" class="form-label fw-bold">Catatan / Keterangan Tambahan (Opsional)</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="3" placeholder="Misal: Request tambahan kasur / barang bawaan">{{ old('catatan') }}</textarea>
                        @error('catatan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>Simpan
                        </button>
                        <a href="{{ route('katalog.show', $kamar->id) }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const hargaBulanan = {{ $kamar->harga_bulanan }};
    function hitungTotal() {
        const durasi = document.getElementById('durasi_bulan').value || 1;
        const total = hargaBulanan * durasi;
        document.getElementById('total_biaya').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }
    window.onload = hitungTotal;
</script>
@endsection
