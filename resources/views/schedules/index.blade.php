@extends('layouts.app')

@section('judul', 'Daftar Jadwal')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Daftar Jadwal Mengajar</h1>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
        @endif
    </div>

    <form method="GET" action="{{ route('jadwal.index') }}" class="card card-body shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filter-guru" class="form-label small">Guru</label>
                <select name="guru" id="filter-guru" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach ($gurus as $guru)
                        <option value="{{ $guru->id }}" @selected(($filters['guru'] ?? null) == $guru->id)>{{ $guru->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filter-kelas" class="form-label small">Kelas</label>
                <select name="kelas" id="filter-kelas" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach ($kelases as $kelas)
                        <option value="{{ $kelas->id }}" @selected(($filters['kelas'] ?? null) == $kelas->id)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filter-mapel" class="form-label small">Mapel</label>
                <select name="mapel" id="filter-mapel" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach ($mapels as $mapel)
                        <option value="{{ $mapel->id }}" @selected(($filters['mapel'] ?? null) == $mapel->id)>{{ $mapel->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3 col-lg-2">
                <label for="filter-hari" class="form-label small">Hari</label>
                <select name="hari" id="filter-hari" class="form-select form-select-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Schedule::HARI as $hari)
                        <option value="{{ $hari }}" @selected(($filters['hari'] ?? null) === $hari)>{{ $hari }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 col-lg-4">
                <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>
                <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Guru</th>
                        <th>Mapel</th>
                        <th>Kelas</th>
                        <th>Ruang</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($schedules as $jadwal)
                        <tr>
                            <td>{{ $jadwal->hari }}</td>
                            <td>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                            <td>{{ $jadwal->teacher->nama_lengkap }}</td>
                            <td>{{ $jadwal->subject->nama_mapel }}</td>
                            <td>{{ $jadwal->kelas->nama_kelas }}</td>
                            <td>{{ $jadwal->room->nama_ruang }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end">
                                    <a href="{{ route('jadwal.edit', $jadwal) }}" class="btn btn-sm btn-warning">Ubah</a>
                                    <form method="POST" action="{{ route('jadwal.destroy', $jadwal) }}" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->isAdmin() ? 7 : 6 }}" class="text-center text-muted py-4">Jadwal belum tersedia.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
