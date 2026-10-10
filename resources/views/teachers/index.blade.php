@extends('layouts.app')

@section('judul', 'Daftar Guru')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Daftar Guru</h1>
        <a href="{{ route('guru.create') }}" class="btn btn-primary">Tambah Guru</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Lengkap</th>
                        <th>Status</th>
                        <th>Akun Login</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($teachers as $teacher)
                        <tr>
                            <td>{{ $teacher->kode_guru }}</td>
                            <td>{{ $teacher->nama_lengkap }}</td>
                            <td>
                                <span class="badge {{ $teacher->status === 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $teacher->status }}
                                </span>
                            </td>
                            <td>{{ $teacher->user?->email ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('guru.edit', $teacher) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form method="POST" action="{{ route('guru.destroy', $teacher) }}" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus guru {{ $teacher->nama_lengkap }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
