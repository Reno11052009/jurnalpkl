@extends('layouts.app')

@section('title', 'Dashboard - Jurnal PKL')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="text-muted">Kelola jurnal PKL Anda di sini</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('jurnal.create') }}" class="btn btn-primary btn-lg">Buat Jurnal Baru</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0">📊 Ringkasan Jurnal Terbaru</h5>
                </div>
                <div class="card-body">
                    @php
                        $recentJurnals = Auth::user()->jurnal()->latest()->limit(5)->get();
                    @endphp

                    @if($recentJurnals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jam Datang</th>
                                        <th>Jam Pulang</th>
                                        <th>Kegiatan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentJurnals as $jurnal)
                                        <tr>
                                            <td><strong>{{ $jurnal->tanggal->format('d/m/Y') }}</strong></td>
                                            <td>{{ $jurnal->jam_datang }}</td>
                                            <td>{{ $jurnal->jam_pulang }}</td>
                                            <td>
                                                <small>{{ Str::limit($jurnal->kegiatan, 50) }}</small>
                                            </td>
                                            <td>
                                                <a href="{{ route('jurnal.show', $jurnal->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                                <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center">
                            <a href="{{ route('jurnal.index') }}" class="btn btn-outline-primary">Lihat Semua Jurnal</a>
                        </div>
                    @else
                        <div class="alert alert-info mb-0">
                            <p>Belum ada jurnal. <a href="{{ route('jurnal.create') }}" class="alert-link">Buat jurnal baru sekarang</a></p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title">Total Jurnal</h6>
                    <h2>{{ Auth::user()->jurnal()->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title">Jurnal Hari Ini</h6>
                    <h2>{{ Auth::user()->jurnal()->whereDate('tanggal', now())->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="card-title">Jurnal Bulan Ini</h6>
                    <h2>{{ Auth::user()->jurnal()->whereMonth('tanggal', now()->month)->count() }}</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .container {
        margin-top: 0;
    }

    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border: none;
    }

    .card-header {
        border-bottom: 1px solid #dee2e6;
    }

    h1 {
        margin-bottom: 0.5rem;
    }
</style>
@endsection
