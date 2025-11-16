<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Keuangan;
use App\Models\Notulensi;
use App\Models\ProgramKerja;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::where('status', 'aktif')->count();
        $totalNotulensi = Notulensi::count();
        $totalProgramKerja = ProgramKerja::count();
        
        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        $notulensiTerbaru = Notulensi::with('anggota')->latest()->take(5)->get();
        $programKerjaAktif = ProgramKerja::where('status', 'berjalan')->latest()->take(5)->get();

        return view('anggota.dashboard', compact(
            'totalAnggota',
            'totalNotulensi',
            'totalProgramKerja',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'notulensiTerbaru',
            'programKerjaAktif'
        ));
    }
}

