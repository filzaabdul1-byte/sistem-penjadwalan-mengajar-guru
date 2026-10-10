@extends('layouts.app')

@section('judul', 'Tambah Kelas')

@section('konten')
    <h1 class="h4 mb-3">Tambah Kelas</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('kelas.store') }}">
                @include('classes._form', ['kelas' => null])

                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('kelas.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
