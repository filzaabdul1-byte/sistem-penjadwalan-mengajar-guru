@extends('layouts.app')

@section('judul', 'Daftar Mata Pelajaran')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Daftar Mata Pelajaran</h1>
        <a href="{{ route('mapel.create') }}" class="btn btn-primary">Tambah Mapel</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Mapel</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>
                            <td>{{ $subject->kode_mapel }}</td>
                            <td>{{ $subject->nama_mapel }}</td>
                            <td class="text-end">
                                <a href="{{ route('mapel.edit', $subject) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form method="POST" action="{{ route('mapel.destroy', $subject) }}" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus mata pelajaran {{ $subject->nama_mapel }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Belum ada data mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
