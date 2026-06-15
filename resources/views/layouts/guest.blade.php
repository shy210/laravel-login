<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-zinc-200 antialiased selection:bg-cyan-500 selection:text-black">
        <div class="flex min-h-screen flex-col items-center justify-center bg-[#09090b] px-6 sm:px-0">
            <div class="mb-8 transition-transform duration-300 hover:scale-105">
                <a href="/">
                    <x-application-logo class="h-16 w-16 fill-current text-cyan-400 drop-shadow-[0_0_15px_rgba(34,211,238,0.3)]" />
                </a>
            </div>

            <div class="w-full sm:max-w-md overflow-hidden rounded-2xl border border-zinc-800/80 bg-[#121214] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.7)] backdrop-blur-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>