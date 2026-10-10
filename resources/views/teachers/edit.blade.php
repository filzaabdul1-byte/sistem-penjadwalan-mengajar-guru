@extends('layouts.app')

@section('judul', 'Ubah Guru')

@section('konten')
    <h1 class="h4 mb-3">Ubah Guru: {{ $teacher->nama_lengkap }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('guru.update', $teacher) }}">
                @csrf
                @method('PUT')

                @include('teachers._form')

                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a href="{{ route('guru.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
