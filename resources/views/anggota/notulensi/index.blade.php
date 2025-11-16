@extends('layouts.anggota')

@section('title', 'Notulensi Rapat')

@section('content')
<div>
    <p class="text-gray-600 mb-6">Anda hanya dapat melihat daftar notulensi. Untuk menambah, mengedit, atau menghapus data, silakan hubungi admin.</p>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($notulensis as $notulensi)
                <li>
                    <div class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <p class="text-sm font-medium text-indigo-600 truncate">{{ $notulensi->judul }}</p>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="flex items-center text-sm text-gray-500">
                                            <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $notulensi->tanggal_rapat->format('d M Y') }} - {{ $notulensi->waktu_rapat }}
                                        </p>
                                        <p class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0 sm:ml-6">
                                            <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                            {{ $notulensi->tempat }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <p>Oleh: {{ $notulensi->anggota->nama }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="ml-4 flex items-center space-x-2">
                                <a href="{{ route('anggota.notulensi.show', $notulensi) }}" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    Belum ada notulensi
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $notulensis->links() }}
    </div>
</div>
@endsection

