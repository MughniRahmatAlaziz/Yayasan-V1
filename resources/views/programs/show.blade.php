<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <img src="{{ Storage::url($program->thumbnail) }}" alt="{{ $program->title }}" class="w-full h-96 object-cover rounded-lg mb-6">

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">
                        {{ $program->title }}
                    </h1>

                    @if (session('success'))
                        <div class="mb-4 font-medium text-sm text-green-600 bg-green-100 p-4 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Progress Bar dan Info Keuangan --}}
                    <div class="my-6">
                        <div class="w-full bg-gray-200 rounded-full h-4">
                            @php
                                $progress = ($program->collected_amount / $program->target_amount) * 100;
                            @endphp
                            <div class="bg-blue-600 h-4 rounded-full" style="width: {{ $progress }}%"></div>
                        </div>
                        <div class="flex justify-between text-lg mt-2 font-semibold">
                            <span>Terkumpul: <b class="text-blue-600">Rp {{ number_format($program->collected_amount) }}</b></span>
                            <span>Target: <b>Rp {{ number_format($program->target_amount) }}</b></span>
                        </div>
                    </div>

                    <div class="prose max-w-none text-gray-700">
                        {!! $program->description !!}
                    </div>

                    @if ($program->donationItems->isNotEmpty())
                        <div class="mt-10">
                            <h2 class="text-2xl font-bold text-gray-800 mb-6">Pilih Objek Donasi</h2>
                            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Objek</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nilai Donasi</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach ($program->donationItems as $item)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $item->name }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($item->amount) }}</td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                            @if($item->status == 'paid') bg-green-100 text-green-800 @endif
                                                            @if($item->status == 'pending') bg-yellow-100 text-yellow-800 @endif
                                                            @if($item->status == 'available') bg-blue-100 text-blue-800 @endif">
                                                            {{ $item->status == 'paid' ? 'Terwakafkan' : $item->status }}
                                                        </span>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        @if ($item->status == 'available')
                                                            <a href="{{ route('donations.create', ['program' => $program, 'item' => $item->id]) }}" class="text-indigo-600 hover:text-indigo-900">Donasi</a>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- AWAL BAGIAN UPDATE PERKEMBANGAN --}}
                    <div class="mt-10">
                        <h2 class="text-2xl font-bold text-gray-800 mb-6">Perkembangan Program</h2>
                        <div class="space-y-8">
                            @forelse ($program->updates as $update)
                                <div class="flex items-start">
                                    <div class="flex-shrink-0">
                                        <div class="bg-blue-500 text-white w-12 h-12 rounded-full flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </div>
                                    </div>
                                    <div class="ml-4">
                                        <h3 class="text-lg font-semibold text-gray-900">{{ $update->title }}</h3>
                                        <p class="text-sm text-gray-500 mb-2">{{ $update->created_at->format('d F Y') }}</p>
                                        @if ($update->image)
                                            <img src="{{ Storage::url($update->image) }}" alt="{{ $update->title }}" class="my-4 rounded-lg shadow-md">
                                        @endif
                                        <div class="prose max-w-none text-gray-700">
                                            {!! $update->description !!}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-gray-50 p-4 rounded-lg text-center">
                                    <p class="text-gray-600">Belum ada update perkembangan untuk program ini.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    {{-- AKHIR BAGIAN UPDATE PERKEMBANGAN --}}

                    <div class="mt-8">
                        <a href="{{ route('donations.create', $program) }}" class="inline-block bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg text-xl">
                            Donasi Sekarang
                        </a>
                    </div>

                    <div class="mt-8 border-t pt-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Bantu Sebarkan Kebaikan Ini</h3>
                        <div class="flex items-center space-x-4">
                            {{-- Tombol WhatsApp --}}
                            <a href="https://api.whatsapp.com/send?text={{ urlencode('Yuk bantu donasi untuk program "' . $program->title . '" di link berikut: ' . url()->current()) }}" target="_blank" class="text-gray-500 hover:text-green-500">
                                <span class="sr-only">WhatsApp</span>
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.433-9.89-9.889-9.89-5.452 0-9.887 4.434-9.889 9.891.001 2.23.654 4.28 1.849 5.978l-1.017 3.716 3.778-1.001z" /></svg>
                            </a>
                            {{-- Tombol Facebook --}}
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" target="_blank" class="text-gray-500 hover:text-blue-600">
                                <span class="sr-only">Facebook</span>
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                            </a>
                            {{-- Tombol Twitter (X) --}}
                            <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode('Yuk bantu donasi untuk program: ' . $program->title) }}" target="_blank" class="text-gray-500 hover:text-black">
                                <span class="sr-only">Twitter</span>
                                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>