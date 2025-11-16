@extends('layouts.anggota')

@section('title', 'Manajemen Keuangan')

@section('content')
<div>
    <p class="text-gray-600 mb-6">Anda hanya dapat melihat daftar keuangan. Untuk menambah, mengedit, atau menghapus data, silakan hubungi admin.</p>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="text-sm font-medium text-green-600">Total Pemasukan</div>
            <div class="text-2xl font-bold text-green-900">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="text-sm font-medium text-red-600">Total Pengeluaran</div>
            <div class="text-2xl font-bold text-red-900">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="text-sm font-medium text-blue-600">Saldo</div>
            <div class="text-2xl font-bold text-blue-900">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($keuangans as $keuangan)
                <li>
                    <div class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $keuangan->jenis === 'pemasukan' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ ucfirst($keuangan->jenis) }}
                                    </span>
                                    <p class="ml-3 text-sm font-medium text-gray-900">{{ $keuangan->kategori }}</p>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="flex items-center text-sm {{ $keuangan->jenis === 'pemasukan' ? 'text-green-600' : 'text-red-600' }} font-bold">
                                            {{ $keuangan->jenis === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($keuangan->jumlah, 0, ',', '.') }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        {{ $keuangan->tanggal->format('d M Y') }}
                                    </div>
                                </div>
                                @if($keuangan->keterangan)
                                <p class="mt-2 text-sm text-gray-600">{{ $keuangan->keterangan }}</p>
                                @endif
                            </div>
                            <div class="ml-4 flex items-center space-x-2">
                                <a href="{{ route('anggota.keuangan.show', $keuangan) }}" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    Belum ada transaksi
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $keuangans->links() }}
    </div>
</div>
@endsection

