@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Dashboard Dosen</h1>
        <p class="text-gray-600 mt-2">Selamat datang, {{ $dosen->nama_dosen }}</p>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Daftar Kelas Saya</h2>
    </div>

    @if ($kelas->isEmpty())
        <div class="text-center p-12 bg-gray-50 rounded-lg">
            <p class="text-gray-500 text-lg">Belum ada kelas</p>
        </div>
    @else
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($kelas as $item)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-800 mb-2">
                            {{ $item->matakuliah->nama_matakuliah }}
                        </h3>
                        
                        <div class="space-y-2 mb-4 text-sm text-gray-600">
                            <p><span class="font-semibold">Kode:</span> {{ $item->matakuliah->kode_matakuliah }}</p>
                            <p><span class="font-semibold">Kelas:</span> {{ $item->nama_kelas }}</p>
                            <p><span class="font-semibold">SKS:</span> {{ $item->matakuliah->sks }}</p>
                            <p><span class="font-semibold">Pertemuan:</span> {{ $item->pertemuans->count() }} dari 14</p>
                        </div>

                        <a href="{{ route('dosen.kelas-detail', $item->id) }}"
                           class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition">
                            Kelola QR Absensi →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
