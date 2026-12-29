@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="grid min-h-[calc(100svh-4rem)] place-items-center">
        <div class="w-full max-w-sm rounded-xl border border-gray-200 bg-white p-7 shadow-sm">
            <h1 class="flex items-center gap-3 text-xl font-semibold">
                @include('layouts.logo')
                Inventaris Kantor
            </h1>
            <p class="mt-3 text-gray-600">Masuk untuk mengelola aset kantor.</p>

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5">
                @csrf
                @if ($errors->any())
                    <p role="alert" class="text-red-700">{{ $errors->first() }}</p>
                @endif
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
                </div>
                <div>
                    <label for="password">Kata sandi</label>
                    <input type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button class="btn w-full">Masuk</button>
            </form>
        </div>
    </div>
@endsection
