@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Absensi</h2>
    <div>
        <a href="{{ route('absensi.rekap') }}" class="btn btn-info me-2">
            <i class="bi bi-graph-up"></i> Rekap Absensi
        </a>
        <a href="{{ route('absensi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Input Absensi
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Guru</th>
                        <th>NIP</th>
                        <th>Status</th>
                        <th>Jam Masuk</th>
                        <th>Jam Pulang</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($absensis as $absensi)
                    <tr>
                        <td>{{ $absensi->tanggal }}</td>
                        <td>{{ $absensi->guru->nama }}</td>
                        <td>{{ $absensi->guru->nip }}</td>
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
                        <td>{{ $absensi->jam_masuk ?? '-' }}</td>
                        <td>{{ $absensi->jam_pulang ?? '-' }}</td>
                        <td>{{ $absensi->keterangan ?? '-' }}</td>
                        <td>
                            <form action="{{ route('absensi.destroy', $absensi->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('Yakin ingin menghapus absensi ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada data absensi</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection