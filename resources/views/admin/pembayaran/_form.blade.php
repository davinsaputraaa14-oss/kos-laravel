@php
    $pilihanStatus = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
    ];
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row g-3">
        <div class="col-md-12">
            <label for="pengajuan_id" class="form-label fw-bold">Pengajuan / Penghuni <span class="text-danger">*</span></label>
            <select id="pengajuan_id" name="pengajuan_id" class="form-select @error('pengajuan_id') is-invalid @enderror" required>
                <option value="">Pilih pengajuan</option>
                @foreach($pengajuans as $pengajuan)
                    <option value="{{ $pengajuan->id }}" {{ (string) old('pengajuan_id', $pembayaran->pengajuan_id ?? '') === (string) $pengajuan->id ? 'selected' : '' }}>
                        {{ $pengajuan->user->name ?? '-' }} ({{ $pengajuan->user->username ?? '-' }}) - Kamar {{ $pengajuan->kamar->nomor_kamar ?? '-' }} - {{ ucfirst($pengajuan->status) }}
                    </option>
                @endforeach
            </select>
            @error('pengajuan_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Jika daftar kosong, belum ada pengajuan yang dapat ditagihkan.</div>
        </div>

        <div class="col-md-6">
            <label for="bulan_tagihan" class="form-label fw-bold">Bulan Tagihan <span class="text-danger">*</span></label>
            <input type="date" id="bulan_tagihan" name="bulan_tagihan" class="form-control @error('bulan_tagihan') is-invalid @enderror" value="{{ old('bulan_tagihan', isset($pembayaran) ? \Carbon\Carbon::parse($pembayaran->bulan_tagihan)->format('Y-m-d') : now()->startOfMonth()->toDateString()) }}" required>
            @error('bulan_tagihan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Tanggal akan disimpan sebagai tanggal 1 pada bulan tersebut.</div>
        </div>

        <div class="col-md-6">
            <label for="jumlah" class="form-label fw-bold">Jumlah (Rp) <span class="text-danger">*</span></label>
            <input type="number" id="jumlah" name="jumlah" min="0" step="0.01" class="form-control @error('jumlah') is-invalid @enderror" value="{{ old('jumlah', $pembayaran->jumlah ?? '') }}" required>
            @error('jumlah')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="status" class="form-label fw-bold">Status <span class="text-danger">*</span></label>
            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                @foreach($pilihanStatus as $nilai => $label)
                    <option value="{{ $nilai }}" {{ old('status', $pembayaran->status ?? 'belum_bayar') === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="tgl_bayar" class="form-label fw-bold">Tanggal Bayar</label>
            <input type="date" id="tgl_bayar" name="tgl_bayar" class="form-control @error('tgl_bayar') is-invalid @enderror" value="{{ old('tgl_bayar', isset($pembayaran) && $pembayaran->tgl_bayar ? \Carbon\Carbon::parse($pembayaran->tgl_bayar)->format('Y-m-d') : '') }}">
            @error('tgl_bayar')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">Boleh dikosongkan. Jika status Lunas dan kosong, akan diisi tanggal hari ini.</div>
        </div>

        <div class="col-md-12">
            <label for="bukti_transfer" class="form-label fw-bold">Bukti Transfer</label>
            <input type="file" id="bukti_transfer" name="bukti_transfer" accept=".jpg,.jpeg,.png,.webp,.pdf" class="form-control @error('bukti_transfer') is-invalid @enderror">
            @error('bukti_transfer')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-text">
                Format JPG, JPEG, PNG, WEBP, atau PDF. Ukuran maksimal 2 MB.
                @if(!empty($pembayaran) && $pembayaran->bukti_transfer)
                    Biarkan kosong jika tidak ingin mengganti bukti saat ini.
                @endif
            </div>
            @if(!empty($pembayaran) && $pembayaran->bukti_transfer)
                <div class="mt-2">
                    <a href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Lihat Bukti Saat Ini</a>
                </div>
            @endif
        </div>
    </div>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1" aria-hidden="true"></i>{{ $submitLabel ?? 'Simpan' }}
        </button>
        <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary">Batal</a>
    </div>
</form>
