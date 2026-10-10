@extends('layouts.app')

@section('judul', 'Dashboard')

@section('konten')
    <h1 class="h4 mb-4">Dashboard</h1>

    <div class="row g-3">
        @foreach ($statistik as $label => $jumlah)
            <div class="col-6 col-md-4 col-lg-2">
                <div class="card text-center h-100 shadow-sm">
                    <div class="card-body">
                        <div class="fs-3 fw-bold text-primary">{{ $jumlah }}</div>
                        <div class="small text-muted">{{ $label }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if (!auth()->user()->isAdmin())
        <p class="text-muted mt-4">
            Lihat <a href="{{ route('jadwal.index') }}">daftar jadwal</a> atau
            <a href="{{ route('jadwal.mingguan') }}">jadwal mingguan</a> mengajar Anda.
        </p>
    @endif
@endsection
