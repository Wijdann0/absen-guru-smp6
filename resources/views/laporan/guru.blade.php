@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Laporan Per Guru</h2>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-5">
                <label for="guru_id" class="form-label">Pilih Guru</label>
                <select class="form-select" id="guru_id" name="guru_id">
                    <option value="">Semua Guru</option>
                    @foreach($gurus as $guru)
                    <option value="{{ $guru->id }}" {{ $guruId == $guru->id ? 'selected' : '' }}>
                        {{ $guru->nama }} ({{ $guru->nip }})
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label for="bulan" class="form-label">Bulan</label>
                <input type="month" class="form-control" id="bulan" name="bulan" value="{{ $bulan }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
            </div>
        </form>

        @if($guruId)
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensi as $item)
                    <tr>
                        <td>{{ $item->tanggal }}</td>
                        <td>
                            @if($item->status == 'hadir')
                                <span class="badge bg-success">Hadir</span>
                            @elseif($item->status == 'sakit')
                                <span class="badge bg-warning">Sakit</span>
                            @elseif($item->status == 'izin')
                                <span class="badge bg-info">Izin</span>
                            @else
                                <span class="badge bg-danger">Alpha</span>
                            @endif
                        </td>
                        <td>{{ $item->jam_masuk ?? '-' }}</td>
                        <td>{{ $item->jam_pulang ?? '-' }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data absensi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endsection