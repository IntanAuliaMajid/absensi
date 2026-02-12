@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">{{ $kelas->matakuliah->nama_matakuliah }}</h1>
            <div class="flex items-center gap-3 mt-2 text-gray-500 font-medium">
                <span class="bg-gray-100 px-2 py-1 rounded text-xs uppercase tracking-wide">Kelas {{ $kelas->nama_kelas }}</span>
                <span class="text-gray-300">|</span>
                <span class="text-sm">Progres: {{ $pertemuans->count() }} / 14 Pertemuan</span>
            </div>
        </div>
        <a href="{{ route('dosen.dashboard') }}" class="text-sm font-bold text-gray-400 hover:text-gray-800 transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    @if (session('success') || session('error'))
        <div class="mb-8 p-4 rounded-2xl border {{ session('success') ? 'bg-green-50 border-green-100 text-green-700' : 'bg-red-50 border-red-100 text-red-700' }} font-medium text-sm flex items-center shadow-sm">
            <span class="mr-2">{{ session('success') ? '✅' : '⚠️' }}</span>
            {{ session('success') ?? session('error') }}
        </div>
    @endif

    <div class="grid gap-4">
        @forelse($pertemuans as $p)
            @php $attendance = $p->absensis->count(); @endphp
            <div class="bg-white border border-gray-100 rounded-2xl p-5 shadow-sm hover:shadow-md transition-all flex flex-col md:flex-row md:items-center justify-between gap-6">
                
                <div class="flex items-center gap-6">
                    <div class="w-14 h-14 bg-gray-50 rounded-2xl flex flex-col items-center justify-center border border-gray-100">
                        <span class="text-[10px] font-black text-gray-400 uppercase">Ptg</span>
                        <span class="text-xl font-black text-gray-800">{{ $p->pertemuan_ke }}</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <h3 class="font-bold text-gray-900">Pertemuan {{ $p->pertemuan_ke }}</h3>
                            @if($p->is_active)
                                <span class="flex h-2 w-2 rounded-full bg-green-500 animate-pulse"></span>
                                <span class="text-[10px] font-bold text-green-600 uppercase tracking-widest">Live</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-400 font-medium leading-none">
                            <span class="text-gray-900">{{ $attendance }}</span> Mahasiswa Hadir
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($p->is_active)
                        <button type="button" data-id="{{ $p->id }}" data-token="{{ $p->qr_token }}" data-pertemuan="{{ $p->pertemuan_ke }}" data-kelas="{{ $p->kelas_id }}" 
                            class="open-qr-btn px-4 py-2 bg-indigo-50 text-indigo-700 hover:bg-indigo-100 text-xs font-bold rounded-xl transition border border-indigo-100">
                            📱 Tampilkan QR
                        </button>
                    @endif

                    <form action="{{ route('dosen.toggle-qr', $p->id) }}" method="POST" class="inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-4 py-2 text-xs font-bold rounded-xl border transition {{ $p->is_active ? 'bg-red-50 text-red-600 border-red-100 hover:bg-red-100' : 'bg-green-50 text-green-600 border-green-100 hover:bg-green-100' }}">
                            {{ $p->is_active ? '🔒 Tutup Akses' : '🔓 Buka Akses' }}
                        </button>
                    </form>

                    <a href="{{ route('dosen.attendance-list', $p->id) }}" class="px-4 py-2 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold rounded-xl transition shadow-sm">
                        📊 Rekap Presensi
                    </a>
                </div>
            </div>
        @empty
            <div class="text-center py-16 bg-gray-50 rounded-3xl border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-medium italic">Belum ada sesi pertemuan yang dibuat.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-12 border-t border-gray-100 pt-8">
        <h4 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4 flex items-center gap-2">
            <span class="p-1 bg-gray-100 rounded">💡</span> Panduan Singkat
        </h4>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="text-sm">
                <p class="font-bold text-gray-700 mb-1">1. Kontrol Akses</p>
                <p class="text-gray-500">Gunakan tombol <b>Buka/Tutup</b> untuk menentukan kapan QR dapat dipindai oleh mahasiswa.</p>
            </div>
            <div class="text-sm">
                <p class="font-bold text-gray-700 mb-1">2. Tampilkan QR</p>
                <p class="text-gray-500">Proyeksikan kode QR di kelas agar mahasiswa bisa melakukan scan dari tempat duduk mereka.</p>
            </div>
            <div class="text-sm">
                <p class="font-bold text-gray-700 mb-1">3. Cek Kehadiran</p>
                <p class="text-gray-500">Data mahasiswa yang masuk akan terupdate secara real-time di menu <b>Rekap Presensi</b>.</p>
            </div>
        </div>
    </div>
</div>

@include('dosen.partials.qr-modal')
@endsection