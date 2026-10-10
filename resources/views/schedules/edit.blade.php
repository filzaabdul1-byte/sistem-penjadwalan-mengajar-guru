@extends('layouts.app')

@section('judul', 'Ubah Jadwal')

@section('konten')
    <h1 class="h4 mb-3">Ubah Jadwal</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('jadwal.update', $jadwal) }}">
                @csrf
                @method('PUT')

                @include('schedules._form')

                <div class="mt-3">
                    <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
                    <a href="{{ route('jadwal.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
