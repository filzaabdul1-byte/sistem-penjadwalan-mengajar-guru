@extends('layouts.app')

@section('judul', 'Tambah Ruang')

@section('konten')
    <h1 class="h4 mb-3">Tambah Ruang</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('ruang.store') }}">
                @include('rooms._form', ['room' => null])

                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('ruang.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
