<x-public-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-8">

            {{-- KOLOM FILTER KATEGORI --}}
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow-lg p-4">
                    <h3 class="font-bold text-lg mb-4">Kategori</h3>
                    <ul>
                        <li class="mb-2">
                            <a href="{{ route('programs.index') }}" class="text-gray-700 hover:text-blue-500">Semua Program</a>
                        </li>
                        @foreach ($categories as $category)
                        <li class="mb-2">
                            <a href="{{ route('programs.index', ['category' => $category->slug]) }}" class="text-gray-700 hover:text-blue-500">{{ $category->name }}</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- KOLOM DAFTAR PROGRAM --}}
            <div class="md:col-span-3">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($programs as $program)
                        <a href="{{ route('programs.show', $program) }}" class="block border rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300">
                            <img src="{{ Storage::url($program->thumbnail) }}" alt="{{ $program->title }}" class="w-full h-48 object-cover">
                            <div class="p-4">
                                @if ($program->category)
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold mb-2 px-2.5 py-0.5 rounded-full">
                                        {{ $program->category->name }}
                                    </span>
                                @endif
                                <h4 class="font-bold text-lg">{{ $program->title }}</h4>
                                {{-- Progress Bar (opsional bisa ditambahkan di sini) --}}
                            </div>
                        </a>
                    @empty
                        <p class="col-span-3 text-center">Tidak ada program donasi yang cocok dengan kriteria ini.</p>
                    @endforelse
                </div>
                <div class="mt-8">
                    {{ $programs->links() }}
                </div>
            </div>

        </div>
    </div>
</x-public-layout>