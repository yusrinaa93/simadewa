@extends('layouts.anggota')

@section('title', 'Detail Program Kerja')

@section('content')
<div>
    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('anggota.program-kerja.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
            ← Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $programKerja->nama_program }}</h2>
        
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        @if($programKerja->status === 'selesai') bg-green-100 text-green-800
                        @elseif($programKerja->status === 'berjalan') bg-blue-100 text-blue-800
                        @elseif($programKerja->status === 'dibatalkan') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800
                        @endif">
                        {{ ucfirst($programKerja->status) }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Tanggal Mulai</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $programKerja->tanggal_mulai->format('d M Y') }}</dd>
            </div>
            @if($programKerja->tanggal_selesai)
            <div>
                <dt class="text-sm font-medium text-gray-500">Tanggal Selesai</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $programKerja->tanggal_selesai->format('d M Y') }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-sm font-medium text-gray-500">Dibuat Oleh</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $programKerja->anggota->nama }}</dd>
            </div>
        </dl>

        <div>
            <dt class="text-sm font-medium text-gray-500 mb-2">Deskripsi</dt>
            <dd class="text-sm text-gray-900 whitespace-pre-wrap">{{ $programKerja->deskripsi }}</dd>
        </div>
    </div>
</div>
@endsection

