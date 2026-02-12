@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800">QR Code Absensi</h1>
                    <p class="text-gray-600 mt-2">{{ $pertemuan->kelas->matakuliah->nama_matakuliah }}</p>
                </div>
                <a href="{{ route('dosen.kelas-detail', $pertemuan->kelas_id) }}" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition">
                    ← Kembali
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-blue-700 mb-2">Pertemuan {{ $pertemuan->pertemuan_ke }}</h2>
                <p class="text-gray-600">Kelas: {{ $pertemuan->kelas->nama_kelas }}</p>
            </div>

            {{-- QR Code Container --}}
            <div class="flex justify-center mb-8">
                <div class="p-8 bg-white border-4 border-gray-300 rounded-lg">
                    <div id="qrcode" style="width: 300px; height: 300px; display: flex; align-items: center; justify-content: center;">
                        <p class="text-gray-500">Generating QR Code...</p>
                    </div>
                </div>
            </div>

            {{-- QR Token Display --}}
            <div class="bg-gray-100 p-4 rounded-lg mb-8 text-center">
                <p class="text-sm text-gray-600 mb-2">Token QR:</p>
                <p class="font-mono text-sm font-semibold text-gray-800 break-all">{{ $pertemuan->qr_token }}</p>
            </div>

            {{-- Instructions --}}
            <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg mb-8">
                <h3 class="text-lg font-semibold text-blue-800 mb-4">📋 Petunjuk:</h3>
                <ul class="space-y-2 text-blue-700">
                    <li>✓ Tampilkan QR Code ini di layar atau projector</li>
                    <li>✓ Mahasiswa dapat memindai dengan kamera smartphone mereka</li>
                    <li>✓ Status kehadiran akan dicatat otomatis sebagai "Hadir"</li>
                    <li>✓ QR Code hanya dapat dipindai selama dibuka</li>
                    <li>✓ Tutup QR Code setelah pertemuan selesai</li>
                </ul>
            </div>

            {{-- Attendance Count --}}
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <div class="bg-green-50 border border-green-200 p-6 rounded-lg text-center">
                    <p class="text-sm text-green-600 mb-2">Mahasiswa Hadir</p>
                    <p class="text-4xl font-bold text-green-700">{{ $pertemuan->absensis->count() }}</p>
                </div>
                <div class="bg-gray-50 border border-gray-200 p-6 rounded-lg text-center">
                    <p class="text-sm text-gray-600 mb-2">QR Status</p>
                    <p class="text-2xl font-bold text-green-600">🟢 Aktif</p>
                </div>
            </div>

            {{-- Close Button --}}
            <div class="flex gap-3">
                <a href="{{ route('dosen.kelas-detail', $pertemuan->kelas_id) }}"
                   class="flex-1 text-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
                    Kembali
                </a>
                <form action="{{ route('dosen.toggle-qr', $pertemuan->id) }}" method="POST" class="flex-1">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition">
                        🔒 Tutup QR Code
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- QR Code Library --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Generate QR Code
        const qrcodeContainer = document.getElementById('qrcode');
        qrcodeContainer.innerHTML = ''; // Clear loading message

        new QRCode(qrcodeContainer, {
            text: "{{ $pertemuan->qr_token }}",
            width: 300,
            height: 300,
            correctLevel: QRCode.CorrectLevel.H,
            colorDark: "#000000",
            colorLight: "#ffffff"
        });

        // Auto-refresh attendance count every 3 seconds
        setInterval(function() {
            location.reload();
        }, 3000);
    });
</script>

@endsection
