@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Permission</h1>
        <p class="text-gray-600 mt-2">Ubah data permission</p>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-8">
        <form action="{{ route('admin.permissions.update', $permission->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Permission Name
                </label>
                <input type="text" id="name" name="name" value="{{ old('name', $permission->name) }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                       placeholder="Contoh: create-users, edit-profile">
                @error('name')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="guard_name" class="block text-sm font-semibold text-gray-700 mb-2">
                    Guard Name
                </label>
                <select id="guard_name" name="guard_name"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="web" {{ old('guard_name', $permission->guard_name) == 'web' ? 'selected' : '' }}>web</option>
                    <option value="api" {{ old('guard_name', $permission->guard_name) == 'api' ? 'selected' : '' }}>api</option>
                </select>
            </div>

            <div class="flex gap-4 pt-6">
                <a href="{{ route('admin.permissions.index') }}"
                   class="flex-1 text-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    ✅ Update Permission
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
