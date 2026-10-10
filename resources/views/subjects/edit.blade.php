@extends('layouts.app')

@section('judul', 'Ubah Mata Pelajaran')

@section('konten')
    <h1 class="h4 mb-3">Ubah Mata Pelajaran: {{ $subject->nama_mapel }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('mapel.update', $subject) }}">
                @csrf
                @method('PUT')

                @include('subjects._form')

                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
