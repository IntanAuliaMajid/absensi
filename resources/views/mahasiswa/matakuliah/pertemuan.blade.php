@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $kelas->matakuliah->nama_matakuliah }}</h1>
                <p class="text-gray-600 mt-2">Kelas: {{ $kelas->nama_kelas }} | Dosen: {{ $kelas->dosen->nama_dosen ?? 'N/A' }}</p>
            </div>
            <a href="{{ route('matakuliah.index') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                Kembali
            </a>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pertemuan</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Waktu Absensi</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pertemuans as $p)
                    @php
                        $absen = $absensiMahasiswa->get($p->id);
                        $status = $absen ? $absen->status : 'Alpha';
                        $statusColor = [
                            'Hadir' => ['badge' => 'bg-green-100 text-green-800', 'icon' => '✓'],
                            'Izin' => ['badge' => 'bg-yellow-100 text-yellow-800', 'icon' => '📋'],
                            'Sakit' => ['badge' => 'bg-blue-100 text-blue-800', 'icon' => '🏥'],
                            'Alpha' => ['badge' => 'bg-red-100 text-red-800', 'icon' => '✗'],
                        ];
                        $color = $statusColor[$status] ?? $statusColor['Alpha'];
                    @endphp
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                            Pertemuan {{ $p->pertemuan_ke }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-semibold {{ $color['badge'] }}">
                                {{ $color['icon'] }} {{ $status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            @if($absen)
                                {{ $absen->created_at->format('d M Y H:i') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            @if(!$absen)
                                <a href="{{ route('absensi.scan', $p->qr_token) }}"
                                   class="inline-block px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition text-xs">
                                    📱 Pindai QR
                                </a>
                            @else
                                <span class="text-green-600 font-semibold text-sm">✓ Tercatat</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Belum ada pertemuan untuk kelas ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
