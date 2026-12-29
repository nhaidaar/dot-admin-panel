<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Inventaris Kantor</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-sm text-gray-900">
    @auth
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex max-w-6xl items-center gap-5 px-4 py-4 sm:px-6">
                <a href="{{ route('assets.index') }}" class="mr-auto flex items-center gap-2 text-base font-semibold">
                    @include('layouts.logo')
                    Inventaris Kantor
                </a>
                <span class="hidden text-gray-600 sm:block">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="font-medium text-gray-700 hover:underline">Keluar</button>
                </form>
            </div>
        </header>
    @endauth

    <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        @if (session('error'))
            <p role="alert" class="mb-4 rounded-md bg-red-100 px-4 py-3 text-red-900">{{ session('error') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
