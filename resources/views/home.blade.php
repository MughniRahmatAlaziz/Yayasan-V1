<x-app-layout>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="relative bg-cover bg-center h-[60vh]" style="background-image: url('{{ $settings->hero_image ? Storage::url($settings->hero_image) : asset('images/hero-bg.jpg') }}');">
                <div class="absolute inset-0 bg-black opacity-50"></div>
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-center items-center text-center">
                    <h1 class="text-4xl md:text-6xl font-extrabold text-white tracking-tight">
                        {{-- Menggunakan data dari settings, dengan teks default jika kosong --}}
                        {{ $settings->hero_title ?? 'Menjadi Jembatan Kebaikan Umat' }}
                    </h1>
                    <p class="mt-6 max-w-3xl text-lg md:text-xl text-gray-200">
                        {{ $settings->hero_subtitle ?? 'Setiap donasi Anda adalah harapan baru bagi mereka yang membutuhkan. Mari bersama wujudkan perubahan.' }}
                    </p>
                    <div class="mt-8">
                        <a href="{{ $settings->hero_button_url ?? route('programs.index') }}" class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg text-lg">
                            {{ $settings->hero_button_text ?? 'Donasi Sekarang' }}
                        </a>
                    </div>
                </div>
            </div>
    </div>

    <div class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl lg:max-w-none">
                <dl class="grid grid-cols-1 gap-0.5 overflow-hidden rounded-2xl text-center sm:grid-cols-2 lg:grid-cols-3">
                    <div class="flex flex-col bg-gray-400/5 p-8">
                        <dt class="text-sm font-semibold leading-6 text-gray-600">Total Donasi Terkumpul</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900">Rp {{ number_format($totalDonation) }}</dd>
                    </div>
                    <div class="flex flex-col bg-gray-400/5 p-8">
                        <dt class="text-sm font-semibold leading-6 text-gray-600">Jumlah Donatur</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($totalDonors) }}</dd>
                    </div>
                    <div class="flex flex-col bg-gray-400/5 p-8">
                        <dt class="text-sm font-semibold leading-6 text-gray-600">Program Aktif</dt>
                        <dd class="order-first text-3xl font-semibold tracking-tight text-gray-900">{{ number_format($activePrograms) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
            
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Program Unggulan') }}
        </h2>
    </x-slot>

    <div class="py-12">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-6">Mari Bantu Mereka yang Membutuhkan</h3>

                    {{-- AWAL BAGIAN GRID PROGRAM --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        @forelse ($programs as $program)
                            {{-- CARD PROGRAM --}}
                            <a href="{{ route('programs.show', $program) }}" class="block border rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">                                <img src="{{ Storage::url($program->thumbnail) }}" alt="{{ $program->title }}" class="w-full h-48 object-cover">
                                <div class="p-4">
                                    @if ($program->category)
                                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold mb-2 px-2.5 py-0.5 rounded-full">
                                            {{ $program->category->name }}
                                        </span>
                                    @endif

                                    <h4 class="font-bold text-lg">{{ $program->title }}</h4>
                                    <div class="mt-4">
                                        @php
                                            $progress = ($program->collected_amount / $program->target_amount) * 100;
                                        @endphp
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $progress }}%"></div>
                                        </div>
                                        <div class="flex justify-between text-sm mt-2">
                                            <span>Terkumpul: <b>Rp {{ number_format($program->collected_amount, 0, ',', '.') }}</b></span>
                                            <span>Target: <b>Rp {{ number_format($program->target_amount, 0, ',', '.') }}</b></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="col-span-3 text-center">Belum ada program donasi yang aktif saat ini.</p>
                        @endforelse

                    </div>
                    {{-- AKHIR BAGIAN GRID PROGRAM --}}
                    <div class="mt-8 text-center">
                        <a href="{{ route('programs.index') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-lg">
                            Lihat Semua Program
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- AWAL BLOK BERITA TERBARU --}}
    <div class="bg-gray-50 py-12 sm:py-16">
        <div class="mx-auto max-w-7xl px-6 lg:px-8">
            <div class="mx-auto max-w-2xl lg:max-w-none text-center">
                <h2 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">Berita & Kegiatan Terbaru</h2>
                <p class="mt-4 text-lg leading-8 text-gray-600">Ikuti perkembangan dan kegiatan terbaru dari yayasan kami.</p>
            </div>
            <div class="mx-auto mt-12 grid max-w-lg gap-8 lg:max-w-none lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="flex flex-col overflow-hidden rounded-lg shadow-lg">
                        <a href="{{ route('posts.show', $post) }}">
                            <div class="flex-shrink-0">
                                <img class="h-48 w-full object-cover" src="{{ $post->image ? Storage::url($post->image) : 'https://via.placeholder.com/400x200' }}" alt="{{ $post->title }}">
                            </div>
                        </a>
                        <div class="flex flex-1 flex-col justify-between bg-white p-6">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-indigo-600">
                                    <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('d F Y') }}</time>
                                </p>
                                <a href="{{ route('posts.show', $post) }}" class="mt-2 block">
                                    <p class="text-xl font-semibold text-gray-900">{{ $post->title }}</p>
                                    <p class="mt-3 text-base text-gray-500">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <div class="mt-8 text-center">
                <a href="{{ route('posts.index') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                    Lihat Semua Berita &rarr;
                </a>
            </div>
        </div>
    </div>
    {{-- AKHIR BLOK BERITA TERBARU --}}
</x-app-layout>