@extends('layouts.app')

@section('judul', 'Ubah Ruang')

@section('konten')
    <h1 class="h4 mb-3">Ubah Ruang: {{ $room->nama_ruang }}</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('ruang.update', $room) }}">
                @csrf
                @method('PUT')

                @include('rooms._form')

                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                <a href="{{ route('ruang.index') }}" class="btn btn-outline-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
