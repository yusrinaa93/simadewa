@extends('layouts.anggota')

@section('title', 'Detail Notulensi')

@section('content')
<div>
    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('anggota.notulensi.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
            ← Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $notulensi->judul }}</h2>
        
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Tanggal Rapat</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $notulensi->tanggal_rapat->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Waktu Rapat</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $notulensi->waktu_rapat }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Tempat</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $notulensi->tempat }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Ditulis Oleh</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $notulensi->anggota->nama }}</dd>
            </div>
        </dl>

        <div class="mb-6">
            <dt class="text-sm font-medium text-gray-500 mb-2">Pembahasan</dt>
            <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $notulensi->pembahasan }}</dd>
        </div>

        <div>
            <dt class="text-sm font-medium text-gray-500 mb-2">Keputusan</dt>
            <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $notulensi->keputusan }}</dd>
        </div>
    </div>
</div>
@endsection

