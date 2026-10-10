@extends('layouts.app')

@section('judul', 'Daftar Ruang')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Daftar Ruang</h1>
        <a href="{{ route('ruang.create') }}" class="btn btn-primary">Tambah Ruang</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Ruang</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rooms as $room)
                        <tr>
                            <td>{{ $room->kode_ruang }}</td>
                            <td>{{ $room->nama_ruang }}</td>
                            <td>
                                <span class="badge {{ $room->status === 'tersedia' ? 'bg-success' : 'bg-danger' }}">
                                    {{ $room->status }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('ruang.edit', $room) }}" class="btn btn-sm btn-warning">Ubah</a>
                                <form method="POST" action="{{ route('ruang.destroy', $room) }}" class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus ruang {{ $room->nama_ruang }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Belum ada data ruang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
