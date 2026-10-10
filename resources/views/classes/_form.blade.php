@csrf

<div class="mb-3">
    <label for="nama_kelas" class="form-label">Nama Kelas</label>
    <input type="text" name="nama_kelas" id="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}"
        class="form-control @error('nama_kelas') is-invalid @enderror" required>
    @error('nama_kelas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tingkat" class="form-label">Tingkat</label>
    <input type="text" name="tingkat" id="tingkat" value="{{ old('tingkat', $kelas->tingkat ?? '') }}"
        class="form-control @error('tingkat') is-invalid @enderror" placeholder="Contoh: X, XI, XII" required>
    @error('tingkat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
