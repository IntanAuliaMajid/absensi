@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800">Admin Dashboard</h1>
        <p class="text-gray-600 mt-2">Kelola sistem absensi QR</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
        <div class="bg-blue-50 border border-blue-200 p-6 rounded-lg">
            <p class="text-sm text-blue-600 mb-2">Total Users</p>
            <p class="text-3xl font-bold text-blue-700">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-green-50 border border-green-200 p-6 rounded-lg">
            <p class="text-sm text-green-600 mb-2">Total Dosen</p>
            <p class="text-3xl font-bold text-green-700">{{ $stats['total_dosen'] }}</p>
        </div>
        <div class="bg-purple-50 border border-purple-200 p-6 rounded-lg">
            <p class="text-sm text-purple-600 mb-2">Total Kelas</p>
            <p class="text-3xl font-bold text-purple-700">{{ $stats['total_kelas'] }}</p>
        </div>
        <div class="bg-yellow-50 border border-yellow-200 p-6 rounded-lg">
            <p class="text-sm text-yellow-600 mb-2">Total Matakuliah</p>
            <p class="text-3xl font-bold text-yellow-700">{{ $stats['total_matakuliah'] }}</p>
        </div>
        <div class="bg-red-50 border border-red-200 p-6 rounded-lg">
            <p class="text-sm text-red-600 mb-2">Total Pertemuan</p>
            <p class="text-3xl font-bold text-red-700">{{ $stats['total_pertemuan'] }}</p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">⚙️ Management</h2>
            <div class="space-y-3">
                <a href="{{ route('admin.permissions.index') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg transition">
                    <p class="font-semibold text-blue-700">🔐 Manage Permissions</p>
                    <p class="text-sm text-blue-600">Edit dan kelola permission sistem</p>
                </a>
                <a href="{{ route('admin.roles.index') }}" class="block p-4 bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg transition">
                    <p class="font-semibold text-green-700">👥 Manage Roles</p>
                    <p class="text-sm text-green-600">Kelola role dan permission assignment</p>
                </a>
                <a href="{{ route('admin.kelas.index') }}" class="block p-4 bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg transition">
                    <p class="font-semibold text-purple-700">📚 Manage Kelas</p>
                    <p class="text-sm text-purple-600">Tambah, edit, dan hapus kelas</p>
                </a>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">📊 System Info</h2>
            <div class="space-y-2 text-gray-700">
                <p><span class="font-semibold">Laravel Version:</span> 11.x</p>
                <p><span class="font-semibold">PHP Version:</span> {{ phpversion() }}</p>
                <p><span class="font-semibold">Database:</span> MySQL</p>
                <p><span class="font-semibold">Environment:</span> {{ config('app.env') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
