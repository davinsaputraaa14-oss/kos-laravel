@php
    $labelPembayaran = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
    ];
    $kelasPembayaran = [
        'belum_bayar' => 'bg-secondary',
        'menunggu_verifikasi' => 'bg-warning text-dark',
        'lunas' => 'bg-success',
        'ditolak' => 'bg-danger',
    ];
@endphp
<span class="badge {{ $kelasPembayaran[$status] ?? 'bg-secondary' }}">{{ $labelPembayaran[$status] ?? $status }}</span>
