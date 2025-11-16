<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Keuangan;

class KeuanganController extends Controller
{
    /**
     * Anggota hanya bisa melihat daftar keuangan (read-only)
     */
    public function index()
    {
        $keuangans = Keuangan::with('anggota')->latest()->paginate(10);
        
        $totalPemasukan = Keuangan::where('jenis', 'pemasukan')->sum('jumlah');
        $totalPengeluaran = Keuangan::where('jenis', 'pengeluaran')->sum('jumlah');
        $saldo = $totalPemasukan - $totalPengeluaran;

        return view('anggota.keuangan.index', compact('keuangans', 'totalPemasukan', 'totalPengeluaran', 'saldo'));
    }

    /**
     * Anggota hanya bisa melihat detail keuangan (read-only)
     */
    public function show(Keuangan $keuangan)
    {
        $keuangan->load('anggota');
        return view('anggota.keuangan.show', compact('keuangan'));
    }
}

