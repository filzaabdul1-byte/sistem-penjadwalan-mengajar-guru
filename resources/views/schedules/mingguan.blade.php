@extends('layouts.app')

@section('judul', 'Jadwal Mingguan')

@section('konten')
    <h1 class="h4 mb-3">Jadwal Mengajar Mingguan</h1>

    <div class="table-responsive">
        <table class="table table-bordered table-striped bg-white shadow-sm mb-4" style="min-width: 640px">
            <thead class="table-primary">
                <tr>
                    <th style="width: 90px">Hari</th>
                    <th style="width: 140px">Jam</th>
                    <th>Guru</th>
                    <th>Mapel</th>
                    <th>Kelas</th>
                    <th>Ruang</th>
                </tr>
            </thead>
            <tbody>
                @foreach (\App\Models\Schedule::HARI as $hari)
                    @php $jadwalHari = $schedules->get($hari); @endphp
                    <tr class="table-light">
                        <td colspan="6" class="fw-bold">{{ $hari }}</td>
                    </tr>
                    @if ($jadwalHari)
                        @foreach ($jadwalHari as $jadwal)
                            <tr>
                                <td class="text-muted">{{ $jadwal->hari }}</td>
                                <td>{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                                <td>{{ $jadwal->teacher->nama_lengkap }}</td>
                                <td>{{ $jadwal->subject->nama_mapel }}</td>
                                <td>{{ $jadwal->kelas->nama_kelas }}</td>
                                <td>{{ $jadwal->room->nama_ruang }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="6" class="text-center text-muted">Jadwal belum tersedia.</td>
                        </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
