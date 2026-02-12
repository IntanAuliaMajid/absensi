@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Permissions untuk Role: {{ $role->name }}</h1>
        <p class="text-gray-600 mt-2">Pilih permission yang diberikan ke role ini</p>
    </div>

    <div class="bg-white rounded-lg shadow p-8">
        <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="grid md:grid-cols-2 gap-6 mb-8">
                @foreach($permissions as $permission)
                    <label class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer transition">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                               {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                               class="w-5 h-5 text-blue-600 rounded focus:ring-2 focus:ring-blue-500">
                        <span class="ml-4">
                            <p class="font-semibold text-gray-800">{{ $permission->name }}</p>
                            <p class="text-sm text-gray-600">{{ $permission->guard_name }}</p>
                        </span>
                    </label>
                @endforeach
            </div>

            @if($permissions->isEmpty())
                <div class="text-center p-8 bg-gray-50 rounded-lg text-gray-600">
                    Belum ada permission untuk dipilih
                </div>
            @endif

            <div class="flex gap-4 pt-6">
                <a href="{{ route('admin.roles.index') }}"
                   class="flex-1 text-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg transition">
                    Batal
                </a>
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition">
                    Update Permissions
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
