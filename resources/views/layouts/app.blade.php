<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'UNAM') }}</title>

        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        
        <script src="https://unpkg.com/lucide@latest"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        
        @livewireStyles
    </head>
    <body class="font-sans antialiased">
        
        <div x-data="{ sidebarOpen: false }" class="min-h-screen bg-gray-100">

            <div x-show="sidebarOpen" @click="sidebarOpen = false" 
                 class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" 
                 x-transition:enter="transition-opacity ease-out duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 x-cloak>
            </div>

            <div class="fixed inset-y-0 left-0 w-64 bg-slate-900 text-white h-full z-50
                        transform transition-transform duration-300 ease-in-out
                        -translate-x-full lg:translate-x-0"
                 x-bind:class="{ 'translate-x-0': sidebarOpen }">
                
                @include('partials.sidebar') </div>

            <div class="flex-1 flex flex-col lg:ml-64">
                
                <livewire:layout.navigation />

                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>

                {{-- @include('partials.footer') --}}
            </div>
        </div>
        
        @livewireScripts
        @stack('scripts') </body>
</html>