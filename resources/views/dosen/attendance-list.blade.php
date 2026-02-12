@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Daftar Kehadiran</h1>
                <p class="text-gray-600 mt-2">{{ $pertemuan->kelas->matakuliah->nama_matakuliah }} - Pertemuan {{ $pertemuan->pertemuan_ke }}</p>
            </div>
            <a href="{{ route('dosen.kelas-detail', $pertemuan->kelas_id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                ← Kembali
            </a>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6 mb-8">
        <div class="bg-green-50 border border-green-200 p-6 rounded-lg">
            <p class="text-sm text-green-600 mb-2">Hadir</p>
            <p class="text-4xl font-bold text-green-700">
                {{ $absencies->where('status', 'Hadir')->count() }}
            </p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg">
            <p class="text-sm text-yellow-600 mb-2">Izin</p>
            <p class="text-4xl font-bold text-yellow-700">
                {{ $absencies->where('status', 'Izin')->count() }}
            </p>
        </div>
        <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg">
            <p class="text-sm text-blue-600 mb-2">Sakit</p>
            <p class="text-4xl font-bold text-blue-700">
                {{ $absencies->where('status', 'Sakit')->count() }}
            </p>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">No</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Nama Mahasiswa</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Waktu Absen</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absencies as $idx => $absensi)
                    @php
                        $statusColor = [
                            'Hadir' => ['badge' => 'bg-green-100 text-green-800', 'icon' => '✓'],
                            'Izin' => ['badge' => 'bg-yellow-100 text-yellow-800', 'icon' => '📋'],
                            'Sakit' => ['badge' => 'bg-blue-100 text-blue-800', 'icon' => '🏥'],
                            'Alpha' => ['badge' => 'bg-red-100 text-red-800', 'icon' => '✗'],
                        ];
                        $color = $statusColor[$absensi->status] ?? $statusColor['Alpha'];
                    @endphp
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $idx + 1 }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                            {{ $absensi->user->name ?? 'N/A' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-semibold {{ $color['badge'] }}">
                                {{ $color['icon'] }} {{ $absensi->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            {{ $absensi->created_at->format('d M Y H:i') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Belum ada data kehadiran
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('dosen.display-qr', $pertemuan->id) }}"
           class="inline-block px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg transition">
            📱 Lihat QR Code
        </a>
    </div>
</div>
@endsection
