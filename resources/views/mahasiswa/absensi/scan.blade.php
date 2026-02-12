@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        {{-- Header --}}
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Scanner QR Absensi</h1>
            <p class="text-gray-600">{{ $pertemuan->kelas->matakuliah->nama_matakuliah }}</p>
        </div>

        {{-- Alert Messages --}}
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        {{-- Pertemuan Info --}}
        <div class="mb-8 p-6 bg-blue-50 border border-blue-200 rounded-lg">
            <div class="text-center">
                <h2 class="text-3xl font-bold text-blue-700 mb-2">Pertemuan {{ $pertemuan->pertemuan_ke }}</h2>
                <p class="text-gray-600">Kelas: {{ $pertemuan->kelas->nama_kelas ?? 'N/A' }}</p>
            </div>
        </div>

        {{-- Existing Absence Check --}}
        @if ($existingAbsensi)
            <div class="mb-6 p-6 bg-green-100 border-2 border-green-400 text-green-700 rounded-lg text-center">
                <p class="font-bold text-2xl mb-2">✓ Absensi Berhasil!</p>
                <p class="text-sm mt-2">Status: <strong>{{ $existingAbsensi->status }}</strong></p>
                <p class="text-sm">Waktu: {{ $existingAbsensi->created_at->format('d M Y H:i') }}</p>
                <a href="{{ route('absensi.show', $pertemuan->kelas_id) }}" class="block mt-6 text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-lg transition w-full font-semibold">
                    Kembali ke Data Absensi
                </a>
            </div>
        @else
            {{-- Scanner Container --}}
            <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
                <div class="relative bg-black" style="aspect-ratio: 4/3;">
                    <video id="qr-video" style="width: 100%; height: 100%; object-fit: cover;"></video>
                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                        <div class="border-2 border-green-400" style="width: 250px; height: 250px;"></div>
                    </div>
                </div>
            </div>

            {{-- Status and Back Button --}}
            <div class="flex gap-3">
                <a href="{{ route('absensi.show', $pertemuan->kelas_id) }}" class="flex-1 text-center bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition">
                    Kembali
                </a>
                <button onclick="startScanner()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                    Mulai Ulang
                </button>
            </div>

            <div id="status" class="mt-6 p-4 bg-gray-100 rounded-lg text-center text-gray-600">
                <p class="text-sm">Mengakses kamera...</p>
            </div>

            {{-- Hidden Form --}}
            <form id="absensiForm" action="{{ route('absensi.store-scan', $pertemuan->qr_token) }}" method="POST" style="display: none;">
                @csrf
                <input type="hidden" name="status" value="Hadir">
            </form>
        @endif
    </div>
</div>

{{-- Include QR Scanner Library --}}
<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.js"></script>

<script>
    let scanning = true;
    const expectedQRToken = "{{ $pertemuan->qr_token }}";

    function startScanner() {
        scanning = true;
        updateStatus('Mengakses kamera...');
        
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
            .then(function(stream) {
                const video = document.getElementById('qr-video');
                video.srcObject = stream;
                video.setAttribute('playsinline', true);
                video.play();
                updateStatus('Arahkan kamera ke QR Code');
                scanFrame();
            })
            .catch(function(err) {
                updateStatus('⚠️ Error akses kamera: ' + err.message, true);
            });
    }

    function scanFrame() {
        if (!scanning) return;

        const video = document.getElementById('qr-video');
        const canvas = document.createElement('canvas');
        const context = canvas.getContext('2d');

        if (video.readyState === video.HAVE_ENOUGH_DATA) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
            const code = jsQR(imageData.data, imageData.width, imageData.height);

            if (code) {
                // Check if scanned code matches expected token
                if (code.data === expectedQRToken) {
                    scanning = false;
                    updateStatus('✓ QR Code Terdeteksi! Memproses absensi...', false, true);
                    setTimeout(() => {
                        document.getElementById('absensiForm').submit();
                    }, 1000);
                } else {
                    updateStatus('⚠️ QR Code tidak sesuai. Coba lagi.', true);
                }
            }
        }

        if (scanning) {
            requestAnimationFrame(scanFrame);
        }
    }

    function updateStatus(message, isError = false, isSuccess = false) {
        const status = document.getElementById('status');
        status.textContent = message;
        status.className = 'mt-6 p-4 rounded-lg text-center text-sm font-semibold';
        
        if (isError) {
            status.className += ' bg-red-100 text-red-700';
        } else if (isSuccess) {
            status.className += ' bg-green-100 text-green-700';
        } else {
            status.className += ' bg-blue-100 text-blue-700';
        }
    }

    // Start scanner on page load
    window.addEventListener('load', startScanner);
</script>

@endsection
