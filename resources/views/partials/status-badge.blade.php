@php
    $st = $status ?? null;

    if ($st === null && isset($prestasi)) {
        if ($prestasi instanceof \Illuminate\Pagination\AbstractPaginator) {
            $st = null;
        } elseif (is_object($prestasi)) {
            $st = $prestasi->status_verifikasi ?? null;
        } elseif (is_array($prestasi)) {
            $st = $prestasi['status_verifikasi'] ?? null;
        }
    }

    $st = $st ?: 'menunggu';

    $badgeClass = match ($st) {
        'terverifikasi' => 'success',
        'menunggu' => 'warning text-dark',
        'perlu_perbaikan' => 'danger',
        'ditolak' => 'secondary',
        default => 'secondary',
    };
    $label = match ($st) {
        'terverifikasi' => 'Terverifikasi',
        'menunggu' => 'Menunggu Verifikasi',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'ditolak' => 'Ditolak',
        default => is_string($st) ? ucfirst(str_replace('_', ' ', $st)) : 'Menunggu',
    };
@endphp
<span class="badge bg-{{ $badgeClass }} px-2 py-1 rounded-pill" style="font-size: 11px;">
    {{ $label }}
</span>
