@csrf

<div class="mb-3">
    <label for="kode_ruang" class="form-label">Kode Ruang</label>
    <input type="text" name="kode_ruang" id="kode_ruang" value="{{ old('kode_ruang', $room->kode_ruang ?? '') }}"
        class="form-control @error('kode_ruang') is-invalid @enderror" required>
    @error('kode_ruang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama_ruang" class="form-label">Nama Ruang</label>
    <input type="text" name="nama_ruang" id="nama_ruang" value="{{ old('nama_ruang', $room->nama_ruang ?? '') }}"
        class="form-control @error('nama_ruang') is-invalid @enderror" required>
    @error('nama_ruang')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
        @foreach (['tersedia', 'tidak tersedia'] as $status)
            <option value="{{ $status }}" @selected(old('status', $room->status ?? 'tersedia') === $status)>{{ $status }}</option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
