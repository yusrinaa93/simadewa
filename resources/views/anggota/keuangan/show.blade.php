@extends('layouts.anggota')

@section('title', 'Detail Transaksi Keuangan')

@section('content')
<div>
    <div class="flex justify-end items-center mb-6">
        <a href="{{ route('anggota.keuangan.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
            ← Kembali
        </a>
    </div>

    <div class="bg-white shadow rounded-lg p-6">
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <dt class="text-sm font-medium text-gray-500">Jenis</dt>
                <dd class="mt-1">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $keuangan->jenis === 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($keuangan->jenis) }}
                    </span>
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Kategori</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $keuangan->kategori }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Jumlah</dt>
                <dd class="mt-1 text-lg font-bold {{ $keuangan->jenis === 'pemasukan' ? 'text-green-600' : 'text-red-600' }}">
                    {{ $keuangan->jenis === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($keuangan->jumlah, 0, ',', '.') }}
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Tanggal</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $keuangan->tanggal->format('d M Y') }}</dd>
            </div>
            @if($keuangan->keterangan)
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Keterangan</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $keuangan->keterangan }}</dd>
            </div>
            @endif
            <div>
                <dt class="text-sm font-medium text-gray-500">Ditambah Oleh</dt>
                <dd class="mt-1 text-sm text-gray-900">{{ $keuangan->anggota->nama }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection

