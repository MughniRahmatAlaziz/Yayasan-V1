<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Yayasan Baitul Yatim') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        {{-- TOMBOL WHATSAPP MELAYANG --}}
            <a href="https://wa.me/6287841359068?text=Assalamualaikum,%20saya%20ingin%20bertanya%20tentang%20program%20donasi." 
            class="fixed bottom-5 right-5 bg-green-500 text-white w-14 h-14 rounded-full flex items-center justify-center shadow-lg hover:bg-green-600 transition" 
            target="_blank">
                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.433-9.89-9.889-9.89-5.452 0-9.887 4.434-9.889 9.891.001 2.23.654 4.28 1.849 5.978l-1.017 3.716 3.778-1.001z"/>
                </svg>
            </a>

           {{-- AWAL FOOTER --}}
            <footer class="bg-gray-800" aria-labelledby="footer-heading">
                <h2 id="footer-heading" class="sr-only">Footer</h2>
                <div class="mx-auto max-w-7xl px-6 pb-8 pt-16 sm:pt-24 lg:px-8 lg:pt-32">
                    <div class="xl:grid xl:grid-cols-3 xl:gap-8">
                        <div class="space-y-8">
                            <x-application-logo class="h-12 w-auto fill-current text-white" />
                            <p class="text-sm leading-6 text-gray-300">Menjadi jembatan kebaikan untuk umat melalui program-program yang transparan, amanah, dan berdampak luas.</p>
                            {{-- Di sini bisa ditambahkan ikon social media --}}
                        </div>
                        <div class="mt-16 grid grid-cols-2 gap-8 xl:col-span-2 xl:mt-0">
                            <div class="md:grid md:grid-cols-2 md:gap-8">
                                <div>
                                    <h3 class="text-sm font-semibold leading-6 text-white">Navigasi</h3>
                                    <ul role="list" class="mt-6 space-y-4">
                                        <li><a href="{{ route('home') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Home</a></li>
                                        <li><a href="{{ route('programs.index') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Program Donasi</a></li>
                                        <li><a href="{{ route('posts.index') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Berita</a></li>
                                        <li><a href="{{ route('page.show', 'tentang-kami') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Tentang Kami</a></li>
                                    </ul>
                                </div>
                                <div class="mt-10 md:mt-0">
                                    <h3 class="text-sm font-semibold leading-6 text-white">Lainnya</h3>
                                    <ul role="list" class="mt-6 space-y-4">
                                        <li><a href="{{ route('galleries.index') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Galeri</a></li>
                                        <li><a href="{{ route('donors.index') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Daftar Donatur</a></li>
                                        <li><a href="{{ route('volunteer.create') }}" class="text-sm leading-6 text-gray-300 hover:text-white">Jadi Relawan</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="md:grid md:grid-cols-1 md:gap-8">
                                <div>
                                    <h3 class="text-sm font-semibold leading-6 text-white">Kontak Kami</h3>
                                    <div class="mt-6 space-y-4 text-sm leading-6 text-gray-300">
                                        <p>Jl. Kebaikan No. 123, Sukabumi, Jawa Barat</p>
                                        <p>+62 812 3456 7890</p>
                                        <p>info@yayasan.com</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-16 border-t border-white/10 pt-8 sm:mt-20 lg:mt-24">
                        <p class="text-xs leading-5 text-gray-400">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                    </div>
                </div>
            </footer>
            {{-- AKHIR FOOTER --}}

            @livewireScripts

    </body>
</html>
