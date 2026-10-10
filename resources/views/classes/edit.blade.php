@extends('layouts.app')

@section('judul', 'Ubah Kelas')

@section('konten')
    <h1 class="h4 mb-3">Ubah Kelas: {{ $kelas->nama_kelas }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('kelas.update', $kelas) }}">
                @csrf
                @method('PUT')

                @include('classes._form')

                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
