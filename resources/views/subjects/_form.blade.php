@csrf

<div class="mb-3">
    <label for="kode_mapel" class="form-label">Kode Mapel</label>
    <input type="text" name="kode_mapel" id="kode_mapel" value="{{ old('kode_mapel', $subject->kode_mapel ?? '') }}"
        class="form-control @error('kode_mapel') is-invalid @enderror" required>
    @error('kode_mapel')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="nama_mapel" class="form-label">Nama Mapel</label>
    <input type="text" name="nama_mapel" id="nama_mapel" value="{{ old('nama_mapel', $subject->nama_mapel ?? '') }}"
        class="form-control @error('nama_mapel') is-invalid @enderror" required>
    @error('nama_mapel')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
