@extends('layouts.anggota')

@section('title', 'Dashboard')

@section('content')
<div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-indigo-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Anggota</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $totalAnggota }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Notulensi</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $totalNotulensi }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Program Kerja</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $totalProgramKerja }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Saldo</dt>
                            <dd class="text-lg font-medium text-gray-900">Rp {{ number_format($saldo, 0, ',', '.') }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Notulensi Terbaru -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Notulensi Terbaru</h3>
                <div class="space-y-4">
                    @forelse($notulensiTerbaru as $notulensi)
                        <div class="border-l-4 border-indigo-500 pl-4">
                            <p class="text-sm font-medium text-gray-900">{{ $notulensi->judul }}</p>
                            <p class="text-sm text-gray-500">{{ $notulensi->tanggal_rapat->format('d M Y') }} - {{ $notulensi->anggota->nama }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada notulensi</p>
                    @endforelse
                </div>
                <div class="mt-4">
                    <a href="{{ route('anggota.notulensi.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Lihat semua →</a>
                </div>
            </div>
        </div>

        <!-- Program Kerja Aktif -->
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Program Kerja Aktif</h3>
                <div class="space-y-4">
                    @forelse($programKerjaAktif as $program)
                        <div class="border-l-4 border-green-500 pl-4">
                            <p class="text-sm font-medium text-gray-900">{{ $program->nama_program }}</p>
                            <p class="text-sm text-gray-500">{{ $program->tanggal_mulai->format('d M Y') }}</p>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 mt-1">
                                {{ ucfirst($program->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Belum ada program kerja aktif</p>
                    @endforelse
                </div>
                <div class="mt-4">
                    <a href="{{ route('anggota.program-kerja.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Lihat semua →</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

