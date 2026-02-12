<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Absensi') }}
        </h2>
    </x-slot>

    <div
        class="min-h-screen py-12 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/image/bg.avif')"
    >
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <!-- Header & Button -->
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-700 ">Data Absensi</h2>

                    @can('input absensi')
                        <a href="/absensi/create"
                           class="inline-flex items-center bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm transition">
                            + Tambah Absensi
                        </a>
                    @endcan
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-200 rounded-lg overflow-hidden">
                        <thead class="bg-gray-100 text-gray-700 text-sm">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama</th>
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Status</th>
                                @can('input absensi')
                                    <th class="px-4 py-3 text-center">Aksi</th>
                                @endcan
                            </tr>
                        </thead>

                        <tbody class="divide-y text-sm">
                            @role('admin')
                                @foreach($absensis as $a)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-2">{{ $a->nama_mahasiswa }}</td>
                                    <td class="px-4 py-2">{{ $a->tanggal }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-2 py-1 rounded text-xs inline-block w-11 text-center
                                            {{ $a->status == 'Hadir'
                                                ? 'bg-green-100 text-green-700'
                                                : ($a->status == 'Izin'
                                                    ? 'bg-yellow-200 text-yellow-700'
                                                    : 'bg-red-100 text-red-700')
                                            }}">
                                            {{ $a->status }}
                                        </span>
                                    </td>

                                    @can('edit absensi')
                                    <td class="px-4 py-2 text-center space-x-2">
                                        <a href="{{ route('absensi.edit', $a->id) }}"
                                           class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                            Edit
                                        </a>

                                        <form action="/absensi/{{ $a->id }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus?')"
                                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                    @endcan
                                </tr>
                                @endforeach
                            @endrole

                            @role('mahasiswa')
                                @foreach($absensis as $a)
                                    @if($a->nama_mahasiswa == auth()->user()->name)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-2">{{ $a->nama_mahasiswa }}</td>
                                        <td class="px-4 py-2">{{ $a->tanggal }}</td>
                                        <td class="px-4 py-2">
                                            <span class="px-2 py-1 rounded text-xs bg-blue-100 text-blue-700">
                                                {{ $a->status }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endif
                                @endforeach
                            @endrole
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
