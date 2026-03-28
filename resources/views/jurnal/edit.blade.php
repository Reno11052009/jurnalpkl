@extends('layouts.app')

@section('title', 'Edit Jurnal - Jurnal PKL')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8 offset-md-2">
            <h2>Edit Jurnal - {{ $jurnal->tanggal->format('d/m/Y') }}</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terjadi Kesalahan!</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('jurnal.update', $jurnal->id) }}" method="POST" class="card p-4">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal *</label>
                    <input type="date" class="form-control @error('tanggal') is-invalid @enderror"
                           id="tanggal" name="tanggal" value="{{ old('tanggal', $jurnal->tanggal) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="jam_datang" class="form-label">Jam Datang *</label>
                    <input type="time" class="form-control @error('jam_datang') is-invalid @enderror"
                           id="jam_datang" name="jam_datang" value="{{ old('jam_datang', $jurnal->jam_datang) }}" required>
                    @error('jam_datang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="jam_pulang" class="form-label">Jam Pulang *</label>
                    <input type="time" class="form-control @error('jam_pulang') is-invalid @enderror"
                           id="jam_pulang" name="jam_pulang" value="{{ old('jam_pulang', $jurnal->jam_pulang) }}" required>
                    @error('jam_pulang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="kegiatan" class="form-label">Kegiatan *</label>
                    <textarea class="form-control @error('kegiatan') is-invalid @enderror"
                              id="kegiatan" name="kegiatan" rows="3" required>{{ old('kegiatan', $jurnal->kegiatan) }}</textarea>
                    @error('kegiatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="langkah" class="form-label">Langkah-Langkah *</label>
                    <textarea class="form-control @error('langkah') is-invalid @enderror"
                              id="langkah" name="langkah" rows="3" required>{{ old('langkah', $jurnal->langkah) }}</textarea>
                    @error('langkah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="alat_bahan" class="form-label">Alat dan Bahan *</label>
                    <textarea class="form-control @error('alat_bahan') is-invalid @enderror"
                              id="alat_bahan" name="alat_bahan" rows="3" required>{{ old('alat_bahan', $jurnal->alat_bahan) }}</textarea>
                    @error('alat_bahan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Update Jurnal</button>
                    <a href="{{ route('jurnal.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .container {
        padding: 2rem 0;
    }

    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }

    .form-label {
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .mb-3 {
        margin-bottom: 1.5rem;
    }
</style>
@endsection
