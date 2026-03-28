@extends('layouts.app')

@section('title', 'Dashboard - Jurnal PKL')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2>Dashboard Jurnal PKL</h2>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('jurnal.create') }}" class="btn btn-primary">Tambah Jurnal Baru</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($jurnals->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam Datang</th>
                        <th>Jam Pulang</th>
                        <th>Kegiatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jurnals as $jurnal)
                        <tr>
                            <td>{{ $jurnal->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $jurnal->jam_datang }}</td>
                            <td>{{ $jurnal->jam_pulang }}</td>
                            <td>
                                <small>{{ Str::limit($jurnal->kegiatan, 50) }}</small>
                            </td>
                            <td>
                                <a href="{{ route('jurnal.show', $jurnal->id) }}" class="btn btn-info btn-sm">Lihat</a>
                                <a href="{{ route('jurnal.edit', $jurnal->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('jurnal.destroy', $jurnal->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus jurnal ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation">
            {{ $jurnals->links() }}
        </nav>
    @else
        <div class="alert alert-info">
            <p>Belum ada jurnal. <a href="{{ route('jurnal.create') }}">Buat jurnal baru</a></p>
        </div>
    @endif
</div>

<style>
    .container {
        padding: 2rem 0;
    }

    .btn {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }

    .table {
        margin-top: 1rem;
    }
</style>
@endsection
