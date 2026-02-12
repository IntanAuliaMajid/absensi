@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
        <div>
            <nav class="flex mb-2 text-xs font-medium uppercase tracking-wider text-gray-400">
                <a href="{{ route('matakuliah.index') }}" class="hover:text-blue-600 transition">Mata Kuliah</a>
                <span class="mx-2">/</span>
                <span>Detail Presensi</span>
            </nav>
            <h1 class="text-3xl font-extrabold text-gray-900 leading-tight">
                {{ $kelas->matakuliah->nama_matakuliah }}
            </h1>
            <p class="text-gray-500 mt-1 font-medium text-lg">
                Kelas {{ $kelas->nama_kelas }} <span class="mx-2 text-gray-300">|</span> {{ $kelas->dosen->nama_dosen ?? 'N/A' }}
            </p>
        </div>
        <a href="{{ route('matakuliah.index') }}" class="text-sm font-semibold text-gray-500 hover:text-gray-800 transition flex items-center gap-1">
            ← Kembali
        </a>
    </div>

    <div class="space-y-4">
        @forelse($pertemuans as $p)
            @php
                $absen = $absensiMahasiswa->get($p->id);
                $status = $absen ? $absen->status : 'Belum Hadir';
                
                $colors = [
                    'Hadir' => 'text-green-600 bg-green-50 border-green-100',
                    'Izin' => 'text-amber-600 bg-amber-50 border-amber-100',
                    'Sakit' => 'text-blue-600 bg-blue-50 border-blue-100',
                    'Alpha' => 'text-red-600 bg-red-50 border-red-100',
                    'Belum Hadir' => 'text-gray-400 bg-gray-50 border-gray-100',
                ];
                $colorClass = $colors[$status] ?? $colors['Belum Hadir'];
            @endphp

            <div class="group flex items-center justify-between p-5 bg-white border border-gray-100 rounded-2xl shadow-sm hover:shadow-md transition-all duration-200">
                <div class="flex items-center gap-5">
                    <div class="flex flex-col items-center justify-center w-12 h-12 bg-gray-50 rounded-xl group-hover:bg-blue-50 transition-colors">
                        <span class="text-xs font-bold text-gray-400 group-hover:text-blue-400 uppercase">Ptg</span>
                        <span class="text-lg font-bold text-gray-700 group-hover:text-blue-700">{{ $p->pertemuan_ke }}</span>
                    </div>

                    <div>
                        <div class="flex items-center gap-3 mb-1">
                            <h3 class="font-bold text-gray-800 text-lg tracking-tight">Pertemuan {{ $p->pertemuan_ke }}</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase border {{ $colorClass }}">
                                {{ $status }}
                            </span>
                        </div>
                        <p class="text-sm text-gray-400 font-medium">
                            @if($absen)
                                Tercatat pada {{ $absen->created_at->format('H:i • d M Y') }}
                            @else
                                Belum ada data absensi
                            @endif
                        </p>
                    </div>
                </div>

                <div>
                    @if(!$absen)
                        <a href="{{ route('absensi.scan', $p->qr_token) }}" 
                           class="inline-flex items-center justify-center px-5 py-2.5 bg-gray-900 hover:bg-blue-600 text-white text-sm font-bold rounded-xl transition-all active:scale-95 shadow-sm">
                            Pindai QR
                        </a>
                    @else
                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-green-50 text-green-500">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="text-center py-20 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-medium">Belum ada jadwal pertemuan tersedia.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection