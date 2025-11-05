@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Rekap Absensi</h2>
    <a href="{{ route('absensi.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Absensi
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-10">
                <label for="bulan" class="form-label">Pilih Bulan</label>
                <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $bulan }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>Hadir</th>
                        <th>Sakit</th>
                        <th>Izin</th>
                        <th>Alpha</th>
                        <th>Total Hari</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gurus as $guru)
                    @php
                        $data = $absensiRekap[$guru->id];
                        $total = $data['hadir'] + $data['sakit'] + $data['izin'] + $data['alpha'];
                        $persentase = $total > 0 ? round(($data['hadir'] / $total) * 100, 2) : 0;
                    @endphp
                    <tr>
                        <td>{{ $guru->nip }}</td>
                        <td>{{ $guru->nama }}</td>
                        <td><span class="badge bg-success">{{ $data['hadir'] }}</span></td>
                        <td><span class="badge bg-warning">{{ $data['sakit'] }}</span></td>
                        <td><span class="badge bg-info">{{ $data['izin'] }}</span></td>
                        <td><span class="badge bg-danger">{{ $data['alpha'] }}</span></td>
                        <td><strong>{{ $total }}</strong></td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar {{ $persentase >= 80 ? 'bg-success' : ($persentase >= 60 ? 'bg-warning' : 'bg-danger') }}" 
                                     role="progressbar" style="width: {{ $persentase }}%">
                                    {{ $persentase }}%
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection