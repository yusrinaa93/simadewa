@extends('layouts.anggota')

@section('title', 'Manajemen Anggota')

@section('content')
<div>
    <p class="text-gray-600 mb-6">Halo.</p>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($anggotas as $anggota)
                <li>
                    <div class="px-4 py-4 sm:px-6 hover:bg-gray-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <div class="h-10 w-10 rounded-full bg-indigo-500 flex items-center justify-center">
                                        <span class="text-white font-medium">{{ substr($anggota->nama, 0, 1) }}</span>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $anggota->nama }}</div>
                                    <div class="text-sm text-gray-500">{{ $anggota->email }}</div>
                                    @if($anggota->nim)
                                        <div class="text-sm text-gray-500">NIM: {{ $anggota->nim }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $anggota->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($anggota->status) }}
                                </span>
                                <a href="{{ route('anggota.anggota.show', $anggota) }}" class="text-indigo-600 hover:text-indigo-900">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-4 py-8 text-center text-gray-500">
                    Belum ada anggota
                </li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $anggotas->links() }}
    </div>
</div>
@endsection

