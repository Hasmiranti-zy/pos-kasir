<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Warung POS') }} - Aplikasi Kasir Ringan</title>

        <!-- Scripts & Styles via Vite -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 min-h-screen flex flex-col">
        @include('layouts.navigation')

        <!-- Page Heading -->
        @isset($header)
            <header class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto py-3 sm:py-4 px-3 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <!-- Global Flash Alerts -->
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 w-full mt-3 sm:mt-4">
            @if (session('success'))
                <div class="p-3.5 mb-3 text-sm text-emerald-800 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between" role="alert">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span class="font-medium text-xs sm:text-sm">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 mb-3 text-sm text-red-800 rounded-xl bg-red-50 border border-red-200" role="alert">
                    <div class="font-semibold text-xs sm:text-sm mb-1">Terjadi kesalahan:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Content: pb-24 on mobile so bottom bar never overlaps content -->
        <main class="flex-1 max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 w-full py-4 sm:py-6 pb-24 md:pb-8">
            {{ $slot }}
        </main>

        <!-- Footer (Hidden on mobile if bottom nav is active to keep screen clean) -->
        <footer class="hidden md:block bg-white border-t border-gray-200 py-4 text-center text-xs text-gray-500">
            &copy; {{ date('Y') }} {{ config('app.name', 'Warung POS') }} &mdash; POS Sederhana &amp; Ultra-Ringan.
        </footer>
    </body>
</html>
