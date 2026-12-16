@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="referrer" content="no-referrer">

    <title>{{ $title ? $title . ' · ' : '' }}{{ config('app.name') }}</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 font-sans text-gray-900 antialiased">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-xl px-4 py-4">
            <a href="{{ route('secrets.create') }}" class="font-semibold">
                {{ config('app.name') }}
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-xl px-4 py-10">
        {{ $slot }}
    </main>
</body>
</html>
