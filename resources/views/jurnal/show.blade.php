@extends('layouts.app')

@section('title', 'Detail Jurnal - Jurnal PKL')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8 offset-md-2">
            <h2>Detail Jurnal - {{ $jurnal->tanggal->format('d/m/Y') }}</h2>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Tanggal:</strong></p>
                            <p>{{ $jurnal->tanggal->format('d/m/Y') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Jam Datang - Jam Pulang:</strong></p>
                            <p>{{ $jurnal->jam_datang }} - {{ $jurnal->jam_pulang }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <p><strong>Kegiatan:</strong></p>
                        <p>{{ $jurnal->kegiatan }}</p>
                    </div>

                    <div class="mb-3">
                        <p><strong>Langkah-Langkah:</strong></p>
                        <p>{{ $jurnal->langkah }}</p>
                    </div>

                    <div class="mb-3">
                        <p><strong>Alat dan Bahan:</strong></p>
                        <p>{{ $jurnal->alat_bahan }}</p>
                    </div>

                    <div class="text-muted small">
                        <p>Dibuat: {{ $jurnal->created_at->format('d/m/Y H:i') }}</p>
                        <p>Terakhir diubah: {{ $jurnal->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="btn btn-warning">Edit</a>
                <a href="{{ route('jurnal.index') }}" class="btn btn-secondary">Kembali</a>
                <form action="{{ route('jurnal.destroy', $jurnal->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus jurnal ini?')">Hapus</button>
                </form>
            </div>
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

    .card-body p {
        margin-bottom: 0.5rem;
    }

    strong {
        color: #333;
    }
</style>
@endsection
