@csrf

@if ($errors->has('jadwal'))
    <div class="alert alert-danger">{{ $errors->first('jadwal') }}</div>
@endif

<div class="row g-3">
    <div class="col-md-6">
        <label for="teacher_id" class="form-label">Guru</label>
        <select name="teacher_id" id="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror" required>
            <option value="">-- Pilih Guru --</option>
            @foreach ($gurus as $guru)
                <option value="{{ $guru->id }}" @selected(old('teacher_id', $jadwal->teacher_id ?? null) == $guru->id)>
                    {{ $guru->nama_lengkap }} ({{ $guru->kode_guru }})
                </option>
            @endforeach
        </select>
        @error('teacher_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="subject_id" class="form-label">Mata Pelajaran</label>
        <select name="subject_id" id="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
            <option value="">-- Pilih Mapel --</option>
            @foreach ($mapels as $mapel)
                <option value="{{ $mapel->id }}" @selected(old('subject_id', $jadwal->subject_id ?? null) == $mapel->id)>
                    {{ $mapel->nama_mapel }} ({{ $mapel->kode_mapel }})
                </option>
            @endforeach
        </select>
        @error('subject_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="class_id" class="form-label">Kelas</label>
        <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
            <option value="">-- Pilih Kelas --</option>
            @foreach ($kelases as $kelas)
                <option value="{{ $kelas->id }}" @selected(old('class_id', $jadwal->class_id ?? null) == $kelas->id)>
                    {{ $kelas->nama_kelas }}
                </option>
            @endforeach
        </select>
        @error('class_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="room_id" class="form-label">Ruang</label>
        <select name="room_id" id="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
            <option value="">-- Pilih Ruang --</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected(old('room_id', $jadwal->room_id ?? null) == $room->id)>
                    {{ $room->nama_ruang }} ({{ $room->kode_ruang }})
                </option>
            @endforeach
        </select>
        @error('room_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="hari" class="form-label">Hari</label>
        <select name="hari" id="hari" class="form-select @error('hari') is-invalid @enderror" required>
            <option value="">-- Pilih Hari --</option>
            @foreach ($haris as $hari)
                <option value="{{ $hari }}" @selected(old('hari', $jadwal->hari ?? null) === $hari)>{{ $hari }}</option>
            @endforeach
        </select>
        @error('hari')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="jam_mulai" class="form-label">Jam Mulai</label>
        <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
            class="form-control @error('jam_mulai') is-invalid @enderror" required>
        @error('jam_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="jam_selesai" class="form-label">Jam Selesai</label>
        <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
            class="form-control @error('jam_selesai') is-invalid @enderror" required>
        @error('jam_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
