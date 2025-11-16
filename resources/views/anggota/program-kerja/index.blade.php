@extends('layouts.anggota')

@section('title', 'Timeline Program Kerja')

@section('content')
<div>
    <p class="text-gray-600 mb-6">Anda hanya dapat melihat daftar program kerja. Untuk menambah, mengedit, atau menghapus data, silakan hubungi admin.</p>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($programKerjas as $program)
                <li>
                    <div class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <p class="text-sm font-medium text-indigo-600 truncate">{{ $program->nama_program }}</p>
                                    <span class="ml-3 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($program->status === 'selesai') bg-green-100 text-green-800
                                        @elseif($program->status === 'berjalan') bg-blue-100 text-blue-800
                                        @elseif($program->status === 'dibatalkan') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst($program->status) }}
                                    </span>
                                </div>
                                <div class="mt-2 sm:flex sm:justify-between">
                                    <div class="sm:flex">
                                        <p class="flex items-center text-sm text-gray-500">
                                            <svg class="mr-1.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $program->tanggal_mulai->format('d M Y') }}
                                            @if($program->tanggal_selesai)
                                                - {{ $program->tanggal_selesai->format('d M Y') }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center text-sm text-gray-500 sm:mt-0">
                                        <p>Oleh: {{ $program->anggota->nama }}</p>
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-gray-600 line-clamp-2">{{ $program->deskripsi }}</p>
                            </div>
                            <div class="ml-4 flex items-center space-x-2">
                                <a href="{{ route('anggota.program-kerja.show', $program) }}" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    Belum ada program kerja
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $programKerjas->links() }}
    </div>
</div>
@endsection

