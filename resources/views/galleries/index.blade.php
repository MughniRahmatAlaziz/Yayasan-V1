<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Galeri Kegiatan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-8">
                @foreach ($albums as $album)
                    <a href="{{ route('galleries.show', $album) }}" class="group">
                        <div class="relative overflow-hidden rounded-lg shadow-lg aspect-w-1 aspect-h-1">
                            <img src="{{ $album->photos->first() ? Storage::url($album->photos->first()->image) : 'https://via.placeholder.com/400' }}" alt="{{ $album->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                            <div class="absolute inset-0 bg-black bg-opacity-50 flex items-end p-4">
                                <h3 class="text-white text-lg font-bold">{{ $album->title }}</h3>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>