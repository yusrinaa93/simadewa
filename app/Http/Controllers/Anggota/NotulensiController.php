<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Notulensi;

class NotulensiController extends Controller
{
    /**
     * Anggota hanya bisa melihat daftar notulensi (read-only)
     */
    public function index()
    {
        $notulensis = Notulensi::with('anggota')->latest()->paginate(10);
        return view('anggota.notulensi.index', compact('notulensis'));
    }

    /**
     * Anggota hanya bisa melihat detail notulensi (read-only)
     */
    public function show(Notulensi $notulensi)
    {
        $notulensi->load('anggota');
        return view('anggota.notulensi.show', compact('notulensi'));
    }
}

