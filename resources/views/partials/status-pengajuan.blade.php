@php
    $labelPengajuan = [
        'pending' => 'Pending',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ];
    $kelasPengajuan = [
        'pending' => 'bg-warning text-dark',
        'disetujui' => 'bg-success',
        'ditolak' => 'bg-danger',
        'dibatalkan' => 'bg-secondary',
    ];
@endphp
<span class="badge {{ $kelasPengajuan[$status] ?? 'bg-secondary' }}">{{ $labelPengajuan[$status] ?? $status }}</span>
