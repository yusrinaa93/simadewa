@extends('layouts.anggota')

@section('title', 'Detail Anggota')

@section('content')
<div>
    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('anggota.anggota.index') }}" class="text-indigo-600 hover:text-indigo-900">← Kembali</a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Nama</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $anggota->nama }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Email</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $anggota->email }}</dd>
            </div>
            @if($anggota->nim)
            <div>
                <dt class="text-sm font-medium text-gray-500">NIM</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $anggota->nim }}</dd>
            </div>
            @endif
            @if($anggota->jurusan)
            <div>
                <dt class="text-sm font-medium text-gray-500">Jurusan</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $anggota->jurusan }}</dd>
            </div>
            @endif
            @if($anggota->no_hp)
            <div>
                <dt class="text-sm font-medium text-gray-500">No. HP</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $anggota->no_hp }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $anggota->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($anggota->status) }}
                    </span>
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection

