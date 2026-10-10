@extends('layouts.app')

@section('judul', 'Tambah Jadwal')

@section('konten')
    <h1 class="h4 mb-3">Tambah Jadwal</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('jadwal.store') }}">
                @include('schedules._form', ['jadwal' => null])

                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
