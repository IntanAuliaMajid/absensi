<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Absensi
        </h2>
    </x-slot>

    <div
        class="min-h-screen py-12 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/image/bg.avif')"
    >
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            <form action="{{ route('absensi.update', $absensi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block">Nama Mahasiswa</label>
                    <input type="text" name="nama_mahasiswa"
                           value="{{ $absensi->nama_mahasiswa }}"
                           class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block">Tanggal</label>
                    <input type="date" name="tanggal"
                           value="{{ $absensi->tanggal }}"
                           class="w-full border rounded px-3 py-2">
                </div>

                <div class="mb-4">
                    <label class="block">Status</label>
                    <select name="status"
                            class="w-full border rounded px-3 py-2">
                        @foreach (['Hadir','Izin','Sakit','Alpha'] as $status)
                            <option value="{{ $status }}"
                                {{ $absensi->status == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button class="bg-blue-600 text-white px-2 py-1.5 rounded">
                    Update
                </button>

                <a href="{{ route('absensi.index') }}"
                    class="bg-gray-600 text-white px-4 py-2 rounded">
                    Batal
                </a>
            </form>

        </div>
    </div>
</x-app-layout>
