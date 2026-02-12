@extends('layouts.app')

@section('content')

    <div
        class="min-h-screen py-12 bg-cover bg-center bg-no-repeat"
        style="background-image: url('/image/bg.avif')"
    >
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-gray-100 text-gray-700">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
@endsection
