<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\ProgramKerja;

class ProgramKerjaController extends Controller
{
    /**
     * Anggota hanya bisa melihat daftar program kerja (read-only)
     */
    public function index()
    {
        $programKerjas = ProgramKerja::with('anggota')->latest()->paginate(10);
        return view('anggota.program-kerja.index', compact('programKerjas'));
    }

    /**
     * Anggota hanya bisa melihat detail program kerja (read-only)
     */
    public function show(ProgramKerja $programKerja)
    {
        $programKerja->load('anggota');
        return view('anggota.program-kerja.show', compact('programKerja'));
    }
}

