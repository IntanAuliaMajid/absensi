@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Kehadiran</h1>
            <p class="text-gray-500 font-medium mt-1">
                {{ $pertemuan->kelas->matakuliah->nama_matakuliah }} 
                <span class="mx-2 text-gray-300">•</span> 
                Pertemuan {{ $pertemuan->pertemuan_ke }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('dosen.kelas-detail', $pertemuan->kelas_id) }}" class="text-sm font-semibold text-gray-500 hover:text-gray-800 transition">
                ← Kembali
            </a>
            @if($pertemuan->is_active)
                <button type="button" data-id="{{ $pertemuan->id }}" data-token="{{ $pertemuan->qr_token }}" data-pertemuan="{{ $pertemuan->pertemuan_ke }}" data-kelas="{{ $pertemuan->kelas_id }}" 
                    class="open-qr-btn px-5 py-2.5 bg-gray-900 hover:bg-blue-600 text-white text-sm font-bold rounded-xl transition shadow-sm">
                    Tampilkan QR
                </button>
            @else
                <span class="px-5 py-2.5 bg-gray-100 text-gray-400 text-sm font-bold rounded-xl border border-gray-200">QR Ditutup</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-10">
        @php
            $stats = [
                ['Hadir', $absencies->where('status', 'Hadir')->count(), 'text-green-600', 'bg-green-50'],
                ['Izin', $absencies->where('status', 'Izin')->count(), 'text-amber-600', 'bg-amber-50'],
                ['Sakit', $absencies->where('status', 'Sakit')->count(), 'text-blue-600', 'bg-blue-50'],
                ['Alpha', $absencies->where('status', 'Alpha')->count(), 'text-red-600', 'bg-red-50'],
            ];
        @endphp

        @foreach($stats as $stat)
        <div class="{{ $stat[3] }} p-5 rounded-2xl border border-white shadow-sm transition hover:scale-[1.02]">
            <p class="text-xs font-bold uppercase tracking-wider {{ $stat[2] }} opacity-80 mb-1">{{ $stat[0] }}</p>
            <p class="text-3xl font-black {{ $stat[2] }}">{{ $stat[1] }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left">
            <thead>
                <tr class="bg-gray-50/50">
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">No</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Mahasiswa</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                    <th class="px-6 py-4 text-[11px] font-bold text-gray-400 uppercase tracking-widest">Waktu Presensi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($absencies as $idx => $absensi)
                    @php
                        $statusStyles = [
                            'Hadir' => 'text-green-600 bg-green-50',
                            'Izin' => 'text-amber-600 bg-amber-50',
                            'Sakit' => 'text-blue-600 bg-blue-50',
                            'Alpha' => 'text-red-600 bg-red-50',
                        ];
                        $style = $statusStyles[$absensi->status] ?? 'text-gray-500 bg-gray-50';
                    @endphp
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-4 text-sm font-medium text-gray-400">
                            {{ sprintf('%02d', $idx + 1) }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-bold text-gray-800">{{ $absensi->user->name ?? 'N/A' }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-3 py-1 rounded-lg text-[11px] font-black uppercase {{ $style }}">
                                {{ $absensi->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 font-medium">
                            {{ $absensi->created_at->format('H:i') }} <span class="mx-1 text-gray-300">•</span> {{ $absensi->created_at->format('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <span class="text-4xl mb-3">😶‍🌫️</span>
                                <p class="text-gray-400 font-medium">Belum ada mahasiswa yang tercatat.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @include('dosen.partials.qr-modal')
</div>
@endsection