@extends('layouts.app')

@section('judul', 'Akses Ditolak')

@section('konten')
    <div class="text-center py-5">
        <h1 class="display-5 text-danger">403</h1>
        <p class="lead">{{ $exception->getMessage() ?: 'Maaf, Anda tidak memiliki akses ke halaman tersebut.' }}</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
    </div>
@endsection
