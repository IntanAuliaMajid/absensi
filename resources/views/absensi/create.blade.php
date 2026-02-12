<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Input Absensi
        </h2>
    </x-slot>
    
    <div
        class="min-h-screen py-12 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/image/bg.avif')"
    >
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

        <h2 class="font-bold text-center text-2xl">Input Absensi</h2>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <strong class="font-bold">Oops!</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/absensi" method="POST">
            @csrf

            <label>Nama Mahasiswa</label><br>
            <input type="text" name="nama_mahasiswa" class="w-full rounded" ><br><br>

            <label>Tanggal</label><br>
            <input type="date" name="tanggal" class="w-full rounded" ><br><br>

            <label>Status</label><br>
            <select name="status" class="w-full rounded" >
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Alpha">Alpha</option>
            </select><br><br>

            <button type="submit" class="bg-pink-500 hover:bg-pink-600 px-2 py-1.5 rounded text-white w-full" >Simpan</button>
        </form>
        </div>
    </div>
</x-app-layout>