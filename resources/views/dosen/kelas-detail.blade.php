@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">{{ $kelas->matakuliah->nama_matakuliah }}</h1>
                <p class="text-gray-600 mt-2">Kelas: {{ $kelas->nama_kelas }} | Pertemuan: {{ $pertemuans->count() }} dari 14</p>
            </div>
            <a href="{{ route('dosen.dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                ← Kembali
            </a>
        </div>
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

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="w-full">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Pertemuan</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Status QR</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Siswa Hadir</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pertemuans as $p)
                    @php
                        $attendance = $p->absensis->count();
                    @endphp
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                            Pertemuan {{ $p->pertemuan_ke }}
                        </td>
                        <td class="px-6 py-4">
                            @if($p->is_active)
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                    🟢 Dibuka
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-700">
                                    ⚫ Ditutup
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <span class="font-semibold">{{ $attendance }}</span> mahasiswa
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            @if($p->is_active)
                                <a href="{{ route('dosen.display-qr', $p->id) }}"
                                   class="inline-block px-3 py-2 bg-purple-600 hover:bg-purple-700 text-white font-semibold rounded-lg transition text-xs">
                                    📱 Tampilkan QR
                                </a>
                            @endif

                            <form action="{{ route('dosen.toggle-qr', $p->id) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                @if($p->is_active)
                                    <button type="submit" class="px-3 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition text-xs">
                                        🔒 Tutup QR
                                    </button>
                                @else
                                    <button type="submit" class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition text-xs">
                                        🔓 Buka QR
                                    </button>
                                @endif
                            </form>

                            <a href="{{ route('dosen.attendance-list', $p->id) }}"
                               class="inline-block px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition text-xs">
                                📊 Lihat Daftar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Belum ada pertemuan. Silakan buat pertemuan baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">💡 Cara Menggunakan:</h3>
        <ol class="list-decimal list-inside space-y-2 text-blue-700">
            <li>Klik <strong>"🔓 Buka QR"</strong> untuk mengaktifkan QR Code</li>
            <li>Klik <strong>"📱 Tampilkan QR"</strong> untuk menampilkan QR Code di layar</li>
            <li>Mahasiswa dapat memindai QR Code untuk absensi otomatis</li>
            <li>Klik <strong>"📊 Lihat Daftar"</strong> untuk melihat mahasiswa yang telah absen</li>
            <li>Klik <strong>"🔒 Tutup QR"</strong> untuk menutup QR Code setelah selesai</li>
        </ol>
    </div>
</div>
@endsection
