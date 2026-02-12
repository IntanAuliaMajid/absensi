@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Daftar Matakuliah</h1>
        <p class="text-gray-600 mt-2">Mata kuliah yang telah Anda ambil</p>
    </div>

    <div class="min-h-screen py-12 bg-cover bg-center bg-no-repeat"
         style="background-image: url('/image/bg.avif')">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                @forelse($krs as $item)

                <a href="{{ route('absensi.show', $item->kelas_id) }}"
                   class="block bg-white rounded-2xl shadow hover:shadow-lg transition p-6">

                    <h3 class="text-lg font-bold text-gray-800 mb-2">
                        {{ $item->kelas->matakuliah->nama_matakuliah }}
                    </h3>

                    <p class="text-sm text-gray-600">
                        Kode: {{ $item->kelas->matakuliah->kode_matakuliah }}
                    </p>

                    <p class="text-sm text-gray-600">
                        Kelas: {{ $item->kelas->nama_kelas }}
                    </p>

                    <p class="text-sm text-gray-600">
                        Dosen: {{ $item->kelas->dosen->nama_dosen ?? 'N/A' }}
                    </p>

                    <p class="text-sm text-gray-600 mt-2">
                        SKS: {{ $item->kelas->matakuliah->sks }}
                    </p>

                    <div class="mt-4 text-blue-600 font-semibold">
                        Lihat Absensi →
                    </div>

                </a>

                @empty
                <div class="col-span-3 text-center text-gray-700">
                    Belum mengambil mata kuliah
                </div>
                @endforelse

            </div>

        </div>
    </div>
</div>
@endsection
