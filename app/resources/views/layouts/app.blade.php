<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ReTech-Market') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/logo/retech-market-logo.png') }}" type="image/png">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-thumb {
            background:     #3B82F6;
            border-radius: 4px;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50">
<div class="min-h-screen flex flex-col">
    <!-- Header with Logo Component -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-14 items-center">
                <!-- Logo Component -->
                <div class="flex-shrink-0 flex items-center space-x-2">
                    <x-logo class="h-10 w-10" /> <!-- Resized logo to 40x40px -->
                    <span class="text-lg font-semibold text-gray-800 hidden md:block">
                        ReTech-Market
                    </span>
                </div>

                <!-- Navigation -->
                <div class="hidden sm:flex sm:items-center sm:ml-6">
                    @include('layouts.navigation')
                </div>
            </div>
        </div>
    </header>

    <!-- Page Content -->
    <main class="flex-grow">
        @isset($header)
            <div class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </div>
        @endisset

        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t py-4">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} ReTech-Market. All rights reserved.
        </div>
    </footer>
</div>
</body>
</html>
