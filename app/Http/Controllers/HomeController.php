<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Absensi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function dashboard()
    {
        $totalGuru = Guru::count();
        $absensiHariIni = Absensi::whereDate('tanggal', today())->count();
        $absensiTerbaru = Absensi::with('guru')
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard', compact('totalGuru', 'absensiHariIni', 'absensiTerbaru'));
    }
}