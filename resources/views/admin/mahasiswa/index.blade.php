@extends('layout.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h4 mb-0">Data Mahasiswa</h1>
            <p class="text-muted small mb-0">Semua mahasiswa terdaftar, termasuk akun baru yang menunggu validasi.</p>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <select name="prodi" class="form-select" aria-label="Program studi" onchange="this.form.submit()">
                <option value="">Semua Jurusan / Program Studi</option>
                @foreach ($prodiList as $pr)
                    <option value="{{ $pr }}" @selected(($f['prodi'] ?? '') === $pr)>{{ $pr }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary">Filter</button>
            <a href="{{ route('admin.mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-stack">
                <thead class="table-light">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Angkatan</th>
                        <th>Status Akun</th>
                        <th class="text-end">Prestasi</th>
                        <th class="text-end">Terverifikasi</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $m)
                        <tr>
                            <td data-label="NIM">{{ $m->nim }}</td>
                            <td data-label="Nama">{{ $m->nama }}</td>
                            <td data-label="Program Studi">{{ $m->prodi ?: '-' }}</td>
                            <td data-label="Angkatan">{{ $m->angkatan ?: '-' }}</td>
                            <td data-label="Status Akun">
                                @if (($m->status_akun ?? 'aktif') === 'menunggu')
                                    <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                                @elseif (($m->status_akun ?? 'aktif') === 'ditolak')
                                    <span class="badge bg-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>
                            <td class="text-end" data-label="Prestasi">{{ $m->prestasi_count }}</td>
                            <td class="text-end" data-label="Terverifikasi">{{ $m->terverifikasi_count }}</td>
                            <td class="text-end text-nowrap" data-label="Aksi">
                                <div class="d-inline-flex flex-wrap gap-1 justify-content-end">
                                    @if (($m->status_akun ?? 'aktif') === 'menunggu')
                                        <form action="{{ route('admin.akun.setujui', $m) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.akun.tolak', $m) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Tolak pendaftaran akun ini?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
                                        </form>
                                    @endif
                                    <a href="{{ route('admin.mahasiswa.show', $m) }}" class="btn btn-sm btn-outline-primary">Riwayat</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data mahasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $mahasiswa->links() }}</div>
@endsection
