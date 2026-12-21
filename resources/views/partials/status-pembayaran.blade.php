@php
    $labelPembayaran = [
        'belum_bayar' => 'Belum Bayar',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
    ];
    $kelasPembayaran = [
        'belum_bayar' => 'bg-secondary bg-opacity-10 text-secondary',
        'menunggu_verifikasi' => 'bg-warning bg-opacity-10 text-warning',
        'lunas' => 'bg-success bg-opacity-10 text-success',
        'ditolak' => 'bg-danger bg-opacity-10 text-danger',
    ];
@endphp
<span class="badge {{ $kelasPembayaran[$status] ?? 'bg-secondary bg-opacity-10 text-secondary' }}">{{ $labelPembayaran[$status] ?? $status }}</span>
