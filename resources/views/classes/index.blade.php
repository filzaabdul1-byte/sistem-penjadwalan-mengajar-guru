@extends('layouts.app')

@section('judul', 'Daftar Kelas')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Daftar Kelas</h1>
        <a href="{{ route('kelas.create') }}" class="btn btn-primary">Tambah Kelas</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kelas as $item)
                        <tr>
                            <td>{{ $item->nama_kelas }}</td>
                            <td>{{ $item->tingkat }}</td>
                            <td class="text-end">
                                <a href="{{ route('kelas.edit', $item) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form method="POST" action="{{ route('kelas.destroy', $item) }}" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kelas {{ $item->nama_kelas }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Belum ada data kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
