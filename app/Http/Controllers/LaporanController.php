<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function laporanGuru(Request $request)
    {
        $guruId = $request->get('guru_id');
        $bulan = $request->get('bulan', date('Y-m'));
        
        $gurus = Guru::all();
        $absensi = collect();
        
        if ($guruId) {
            $absensi = Absensi::with('guru')
                ->where('guru_id', $guruId)
                ->whereYear('tanggal', substr($bulan, 0, 4))
                ->whereMonth('tanggal', substr($bulan, 5, 2))
                ->orderBy('tanggal', 'desc')
                ->get();
        }
        
        return view('laporan.guru', compact('gurus', 'absensi', 'guruId', 'bulan'));
    }
    
    public function laporanKeseluruhan(Request $request)
    {
        $bulan = $request->get('bulan', date('Y-m'));
        
        $gurus = Guru::all();
        $rekap = [];
        
        foreach ($gurus as $guru) {
            $rekap[$guru->id] = [
                'hadir' => Absensi::where('guru_id', $guru->id)
                    ->where('status', 'hadir')
                    ->whereYear('tanggal', substr($bulan, 0, 4))
                    ->whereMonth('tanggal', substr($bulan, 5, 2))
                    ->count(),
                'sakit' => Absensi::where('guru_id', $guru->id)
                    ->where('status', 'sakit')
                    ->whereYear('tanggal', substr($bulan, 0, 4))
                    ->whereMonth('tanggal', substr($bulan, 5, 2))
                    ->count(),
                'izin' => Absensi::where('guru_id', $guru->id)
                    ->where('status', 'izin')
                    ->whereYear('tanggal', substr($bulan, 0, 4))
                    ->whereMonth('tanggal', substr($bulan, 5, 2))
                    ->count(),
                'alpha' => Absensi::where('guru_id', $guru->id)
                    ->where('status', 'alpha')
                    ->whereYear('tanggal', substr($bulan, 0, 4))
                    ->whereMonth('tanggal', substr($bulan, 5, 2))
                    ->count(),
            ];
        }
        
        return view('laporan.keseluruhan', compact('gurus', 'rekap', 'bulan'));
    }
}