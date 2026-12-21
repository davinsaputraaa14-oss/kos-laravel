@php
    $labelPengajuan = [
        'pending' => 'Pending',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ];
    $kelasPengajuan = [
        'pending' => 'bg-warning bg-opacity-10 text-warning',
        'disetujui' => 'bg-success bg-opacity-10 text-success',
        'ditolak' => 'bg-danger bg-opacity-10 text-danger',
        'dibatalkan' => 'bg-secondary bg-opacity-10 text-secondary',
    ];
@endphp
<span class="badge {{ $kelasPengajuan[$status] ?? 'bg-secondary bg-opacity-10 text-secondary' }}">{{ $labelPengajuan[$status] ?? $status }}</span>
