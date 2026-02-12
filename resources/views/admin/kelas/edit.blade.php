@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Kelas</h1>
        <p class="text-gray-600 mt-2">Ubah data kelas</p>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
        <form action="{{ route('admin.kelas.update', $kelas->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="nama_kelas" class="block text-sm font-semibold text-gray-700 mb-2">
                    Nama Kelas
                </label>
                <input type="text" id="nama_kelas" name="nama_kelas" value="{{ old('nama_kelas', $kelas->nama_kelas) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama_kelas') border-red-500 @enderror"
                       placeholder="Contoh: A, B, C">
                @error('nama_kelas')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="matakuliah_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Matakuliah
                </label>
                <select id="matakuliah_id" name="matakuliah_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('matakuliah_id') border-red-500 @enderror">
                    <option value="">-- Pilih Matakuliah --</option>
                    @foreach($matakuliah as $mk)
                        <option value="{{ $mk->id }}" {{ old('matakuliah_id', $kelas->matakuliah_id) == $mk->id ? 'selected' : '' }}>
                            {{ $mk->nama_matakuliah }} ({{ $mk->kode_matakuliah }})
                        </option>
                    @endforeach
                </select>
                @error('matakuliah_id')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="dosen_id" class="block text-sm font-semibold text-gray-700 mb-2">
                    Dosen Pengampu
                </label>
                <select id="dosen_id" name="dosen_id"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('dosen_id') border-red-500 @enderror">
                    <option value="">-- Pilih Dosen --</option>
                    @foreach($dosen as $d)
                        <option value="{{ $d->id }}" {{ old('dosen_id', $kelas->dosen_id) == $d->id ? 'selected' : '' }}>
                            {{ $d->nama_dosen }} ({{ $d->nidn }})
                        </option>
                    @endforeach
                </select>
                @error('dosen_id')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-6">
                <a href="{{ route('admin.kelas.index') }}"
                   class="flex-1 text-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    ✅ Update Kelas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
