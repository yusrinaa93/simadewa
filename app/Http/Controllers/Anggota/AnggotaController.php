<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Anggota as AnggotaModel;

class AnggotaController extends Controller
{
    /**
     * Anggota hanya bisa melihat daftar anggota (read-only)
     */
    public function index()
    {
        $anggotas = AnggotaModel::where('status', 'aktif')->latest()->paginate(10);
        return view('anggota.anggota.index', compact('anggotas'));
    }

    /**
     * Anggota hanya bisa melihat detail anggota (read-only)
     */
    public function show(AnggotaModel $anggota)
    {
        return view('anggota.anggota.show', compact('anggota'));
    }
}

