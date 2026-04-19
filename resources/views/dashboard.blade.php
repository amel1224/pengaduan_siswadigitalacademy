@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="w-full max-w-md bg-white rounded-lg shadow-md p-8">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-700">Dashboard</h2>
        <div class="text-center text-gray-600 text-lg">
            Halo, {{ Auth::user()->nama ?? Auth::user()->username }}!
        </div>
    </div>
</div>
@endsection
