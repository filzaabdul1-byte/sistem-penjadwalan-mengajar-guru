@csrf

<div class="mb-3">
    <label for="kode_guru" class="form-label">Kode Guru</label>
    <input type="text" name="kode_guru" id="kode_guru" value="{{ old('kode_guru', $teacher->kode_guru ?? '') }}"
        class="form-control @error('kode_guru') is-invalid @enderror" required>
    @error('kode_guru')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
    <input type="text" name="nama_lengkap" id="nama_lengkap"
        value="{{ old('nama_lengkap', $teacher->nama_lengkap ?? '') }}"
        class="form-control @error('nama_lengkap') is-invalid @enderror" required>
    @error('nama_lengkap')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
        @foreach (['aktif', 'nonaktif'] as $status)
            <option value="{{ $status }}" @selected(old('status', $teacher->status ?? 'aktif') === $status)>{{ $status }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
