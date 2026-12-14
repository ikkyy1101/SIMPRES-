@extends('layout.app')

@section('title', 'Dashboard Mahasiswa')

@section('content')
<div class="container-fluid p-0">
    <!-- Greeting Section -->
    <div class="d-flex flex-wrap align-items-center justify-content-between mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold mb-1" style="color: #1e293b;">
                Halo, {{ $user->nama ?? $user->username }} <span aria-hidden="true">👋</span>
            </h1>
            <p class="mb-1" style="color: #54511a; font-style: italic; font-weight: 600;">
                Raih Prestasimu, Mengukir Masa Depan.
            </p>
            @if($totalBintang > 0)
                <p class="text-muted mb-2 small">
                    Selamat atas penghargaan yang Anda peroleh!
                </p>
                <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3" style="background-color: rgba(207, 168, 60, 0.14);">
                    <span class="fw-bold fs-5" style="color: #8a6d1f;">{{ $totalBintang }}</span>
                    <i class="bi bi-star-fill" style="color: #cfa83c;" aria-hidden="true"></i>
                    <span class="small fw-semibold" style="color: #6b5416;">bintang dari {{ $terverifikasi }} prestasi terverifikasi</span>
                </div>
            @else
                <p class="text-muted mb-2 small">
                    Belum ada bintang penghargaan. Ajukan prestasi dan tunggu verifikasi admin.
                </p>
            @endif
        </div>
        <div>
            <a href="{{ route('mahasiswa.prestasi.create') }}" class="btn btn-olive shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Prestasi Baru
            </a>
        </div>
    </div>

    <!-- 4 Summary Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon olive">
                    <i class="bi bi-trophy-fill"></i>
                </div>
                <div>
                    <div class="stat-number">{{ $totalPrestasi }}</div>
                    <div class="stat-label">Total Prestasi</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(91, 103, 67, 0.12); color: #4a5435;">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <div>
                    <div class="stat-number">{{ $totalPPA }}</div>
                    <div class="stat-label">Prestasi Akademik (PPA)</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon" style="background: rgba(122, 28, 44, 0.12); color: #7a1c2c;">
                    <i class="bi bi-palette-fill"></i>
                </div>
                <div>
                    <div class="stat-number">{{ $totalPPNA }}</div>
                    <div class="stat-label">Prestasi Non-Akademik (PPNA)</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon warning">
                    <i class="bi bi-star-fill"></i>
                </div>
                <div>
                    <div class="stat-number text-warning">{{ $totalBintang }}</div>
                    <div class="stat-label">Bintang Penghargaan</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status ringkas -->
    <div class="row g-3 mb-4">
        <div class="col-4">
            <div class="stat-card py-3">
                <div>
                    <div class="stat-number text-success fs-4">{{ $terverifikasi }}</div>
                    <div class="stat-label">Terverifikasi</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="stat-card py-3">
                <div>
                    <div class="stat-number text-warning fs-4">{{ $dalamProses }}</div>
                    <div class="stat-label">Dalam Proses</div>
                </div>
            </div>
        </div>
        <div class="col-4">
            <div class="stat-card py-3">
                <div>
                    <div class="stat-number text-danger fs-4">{{ $perluPerbaikan }}</div>
                    <div class="stat-label">Perlu Perbaikan</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Daftar prestasi terbaru -->
        <div class="col-lg-8">
            <div class="content-card h-100">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-journal-check" style="color: var(--simpres-olive);"></i> Prestasi Terbaru Saya
                    </h2>
                    <a href="{{ route('mahasiswa.prestasi.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 table-stack">
                        <thead class="table-light">
                            <tr>
                                <th style="font-size: 13px;">Nama Prestasi</th>
                                <th style="font-size: 13px;">Kategori</th>
                                <th style="font-size: 13px;">Tingkat</th>
                                <th style="font-size: 13px;">Tahun</th>
                                <th style="font-size: 13px;">Perolehan Juara</th>
                                <th style="font-size: 13px;">Status</th>
                                <th style="font-size: 13px;">Skor</th>
                                <th style="font-size: 13px;">Bintang</th>
                                <th class="text-center" style="font-size: 13px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatPrestasi as $item)
                                <tr>
                                    <td data-label="Nama Prestasi">
                                        <span>
                                            <span class="fw-semibold d-block">{{ $item->nama_prestasi }}</span>
                                            <small class="text-muted">{{ $item->penyelenggara }}</small>
                                        </span>
                                    </td>
                                    <td data-label="Kategori">
                                        <span class="badge bg-light text-dark border">{{ $item->jenisLabel() }}</span>
                                    </td>
                                    <td data-label="Tingkat">
                                        <span class="small">{{ $item->tingkatLabel() }}</span>
                                    </td>
                                    <td data-label="Tahun">
                                        <span class="small">{{ $item->tahun_perolehan }}</span>
                                    </td>
                                    <td data-label="Perolehan Juara">
                                        <span class="small fw-semibold">{{ $item->perolehanLabel() }}</span>
                                    </td>
                                    <td data-label="Status">
                                        @include('partials.status-badge', ['prestasi' => $item])
                                    </td>
                                    <td data-label="Skor">
                                        <strong class="{{ $item->skor ? 'text-success' : 'text-muted' }}">
                                            {{ $item->skor !== null ? number_format($item->skor, 0) : '-' }}
                                        </strong>
                                    </td>
                                    <td data-label="Bintang">
                                        <span class="text-nowrap fw-semibold" style="color: #8a6d1f;">
                                            {{ $item->bintang() }} <i class="bi bi-star-fill" style="color: #cfa83c;" aria-hidden="true"></i>
                                        </span>
                                    </td>
                                    <td class="text-center text-nowrap" data-label="Aksi">
                                        <a href="{{ route('mahasiswa.prestasi.show', $item) }}" class="btn btn-sm btn-outline-primary rounded-circle" title="Lihat Detail" aria-label="Lihat detail {{ $item->nama_prestasi }}">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($item->status_verifikasi === 'perlu_perbaikan')
                                            <a href="{{ route('mahasiswa.prestasi.edit', $item) }}" class="btn btn-sm btn-outline-warning rounded-circle ms-1" title="Perbaiki Data" aria-label="Perbaiki data {{ $item->nama_prestasi }}">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                        Belum ada prestasi yang diajukan.
                                        <div class="mt-2">
                                            <a href="{{ route('mahasiswa.prestasi.create') }}" class="btn btn-sm btn-olive">
                                                Tambah Prestasi Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Rekapitulasi juara & pengumuman -->
        <div class="col-lg-4">
            <div class="content-card mb-4">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-award-fill" style="color: var(--simpres-gold);"></i> Rekapitulasi Prestasi
                    </h2>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($rekapPerolehan as $label => $jumlah)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="small">{{ $label }}</span>
                            <span class="fw-bold">{{ $jumlah }} kali</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="content-card">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-megaphone-fill text-warning"></i> Pengumuman Terbaru
                    </h2>
                    <a href="{{ route('mahasiswa.notifikasi.index') }}" class="small text-decoration-none">Semua</a>
                </div>

                @if($pengumuman->isNotEmpty())
                    <div class="d-flex flex-column gap-3">
                        @foreach ($pengumuman as $notif)
                            <div class="p-3 rounded-3 bg-light border-start border-4 @if(str_contains(strtolower($notif->judul), 'terverifikasi')) border-success @elseif(str_contains(strtolower($notif->judul), 'perbaikan')) border-danger @else border-warning @endif">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <strong class="small" style="color: #1e293b;">{{ $notif->judul }}</strong>
                                    <small class="text-muted" style="font-size: 11px;">{{ $notif->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0 text-muted" style="font-size: 12px; line-height: 1.4;">
                                    {{ Str::limit($notif->pesan, 100) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-bell-slash fs-3 d-block mb-1 text-secondary"></i>
                        <small>Belum ada pengumuman atau notifikasi baru.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Grafik kategori & tren perkembangan -->
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="content-card h-100">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-bar-chart-fill" style="color: var(--simpres-olive);"></i> Jumlah Prestasi Berdasarkan Kategori
                    </h2>
                </div>
                <div style="height: 260px;">
                    <canvas id="chartKategoriMahasiswa"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="content-card h-100">
                <div class="content-card-header">
                    <h2 class="content-card-title">
                        <i class="bi bi-graph-up-arrow" style="color: var(--simpres-maroon);"></i> Perkembangan Prestasi per Tahun
                    </h2>
                </div>
                <div style="height: 260px;">
                    <canvas id="chartTrenMahasiswa"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctxKategori = document.getElementById('chartKategoriMahasiswa');
        if (ctxKategori) {
            new Chart(ctxKategori, {
                type: 'bar',
                data: {
                    labels: {!! json_encode(array_keys($prestasiPerKategori)) !!},
                    datasets: [{
                        label: 'Jumlah Prestasi',
                        data: {!! json_encode(array_values($prestasiPerKategori)) !!},
                        backgroundColor: '#5b6743',
                        borderRadius: 8,
                        maxBarThickness: 38
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        const ctxTren = document.getElementById('chartTrenMahasiswa');
        if (ctxTren) {
            new Chart(ctxTren, {
                type: 'line',
                data: {
                    labels: {!! json_encode(array_keys($trenTahunan)) !!},
                    datasets: [{
                        label: 'Jumlah Prestasi',
                        data: {!! json_encode(array_values($trenTahunan)) !!},
                        borderColor: '#7a1c2c',
                        backgroundColor: 'rgba(122, 28, 44, 0.12)',
                        fill: true,
                        tension: 0.3,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { stepSize: 1, precision: 0 } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>
@endpush
