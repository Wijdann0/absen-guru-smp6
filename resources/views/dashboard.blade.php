@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <h1>Selamat Datang di Aplikasi Absensi Guru</h1>
        <p class="lead">SMP 6 Cendrawasih</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalGuru }}</h4>
                        <p>Total Guru</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-people fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $absensiHariIni }}</h4>
                        <p>Absensi Hari Ini</p>
                    </div>
                    <div class="align-self-center">
                        <i class="bi bi-calendar-check fs-1"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-speedometer2"></i> Menu Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('guru.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-person-plus"></i> Tambah Guru
                    </a>
                    <a href="{{ route('absensi.create') }}" class="btn btn-outline-success">
                        <i class="bi bi-plus-circle"></i> Input Absensi
                    </a>
                    <a href="{{ route('absensi.rekap') }}" class="btn btn-outline-info">
                        <i class="bi bi-graph-up"></i> Rekap Absensi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-8 mb-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-clock-history"></i> Absensi Terbaru
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Guru</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($absensiTerbaru as $absensi)
                            <tr>
                                <td>{{ $absensi->tanggal }}</td>
                                <td>{{ $absensi->guru->nama }}</td>
                                <td>
                                    @if($absensi->status == 'hadir')
                                        <span class="badge bg-success">Hadir</span>
                                    @elseif($absensi->status == 'sakit')
                                        <span class="badge bg-warning">Sakit</span>
                                    @elseif($absensi->status == 'izin')
                                        <span class="badge bg-info">Izin</span>
                                    @else
                                        <span class="badge bg-danger">Alpha</span>
                                    @endif
                                </td>
                                <td>{{ $absensi->keterangan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection