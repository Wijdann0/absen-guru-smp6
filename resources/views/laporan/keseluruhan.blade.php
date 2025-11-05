@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Keseluruhan</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-10">
                <label for="bulan" class="form-label">Bulan</label>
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
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($gurus as $guru)
                    <tr>
                        <td>{{ $guru->nip }}</td>
                        <td>{{ $guru->nama }}</td>
                        <td><span class="badge bg-success">{{ $rekap[$guru->id]['hadir'] }}</span></td>
                        <td><span class="badge bg-warning">{{ $rekap[$guru->id]['sakit'] }}</span></td>
                        <td><span class="badge bg-info">{{ $rekap[$guru->id]['izin'] }}</span></td>
                        <td><span class="badge bg-danger">{{ $rekap[$guru->id]['alpha'] }}</span></td>
                        <td><strong>{{ array_sum($rekap[$guru->id]) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection