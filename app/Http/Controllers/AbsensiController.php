<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index()
    {
        $absensis = Absensi::with('guru')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('absensi.index', compact('absensis'));
    }

    public function create()
    {
        $gurus = Guru::all();
        return view('absensi.create', compact('gurus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:hadir,sakit,izin,alpha',
            'jam_masuk' => 'nullable|required_if:status,hadir|date_format:H:i',
            'jam_pulang' => 'nullable|required_if:status,hadir|date_format:H:i|after:jam_masuk',
            'keterangan' => 'nullable|string|max:255'
        ], [
            'jam_pulang.after' => 'Jam pulang harus setelah jam masuk',
            'jam_masuk.required_if' => 'Jam masuk wajib diisi ketika status Hadir',
            'jam_pulang.required_if' => 'Jam pulang wajib diisi ketika status Hadir'
        ]);

        // Cek apakah sudah ada absensi untuk guru dan tanggal yang sama
        $existing = Absensi::where('guru_id', $request->guru_id)
            ->where('tanggal', $request->tanggal)
            ->first();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'Absensi untuk guru ini pada tanggal tersebut sudah ada')
                ->withInput();
        }

        Absensi::create($request->all());

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil ditambahkan');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('absensi.index')
            ->with('success', 'Absensi berhasil dihapus');
    }

    public function rekap(Request $request)
    {
        $bulan = $request->get('bulan', date('Y-m'));
        $gurus = Guru::all();
        
        $absensiRekap = [];
        foreach ($gurus as $guru) {
            $absensiRekap[$guru->id] = [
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

        return view('absensi.rekap', compact('gurus', 'absensiRekap', 'bulan'));
    }

    // HAPUS method show jika ada, karena kita tidak membutuhkannya
    // public function show($id)
    // {
    //     // Method ini tidak diperlukan
    // }
}