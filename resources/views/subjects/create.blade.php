@extends('layouts.app')

@section('judul', 'Tambah Mata Pelajaran')

@section('konten')
    <h1 class="h4 mb-3">Tambah Mata Pelajaran</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('mapel.store') }}">
                @include('subjects._form', ['subject' => null])

                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
