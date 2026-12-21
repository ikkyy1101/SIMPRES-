@extends('layout.app')

@section('title', 'Validasi Akun')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="h4 mb-0">Validasi Akun Mahasiswa</h1>
            <p class="text-muted small mb-0">Akun mahasiswa baru dapat masuk setelah disetujui admin.</p>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-stack">
                <thead class="table-light">
                    <tr>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Program Studi</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akun as $m)
                        <tr>
                            <td data-label="NIM">{{ $m->nim ?: '-' }}</td>
                            <td data-label="Nama">{{ $m->nama }}</td>
                            <td data-label="Program Studi">{{ $m->prodi ?: '-' }}</td>
                            <td data-label="Username">{{ $m->username }}</td>
                            <td data-label="Email">{{ $m->email }}</td>
                            <td data-label="Tanggal Daftar">{{ $m->created_at?->format('d-m-Y H:i') }}</td>
                            <td class="text-end" data-label="Aksi">
                                <div class="d-inline-flex gap-2">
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
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada pendaftaran akun yang menunggu validasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
