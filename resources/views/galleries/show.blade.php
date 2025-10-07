<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $album->title }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8 prose max-w-none">{!! $album->description !!}</div>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                @foreach ($album->photos as $photo)
                    <div class="overflow-hidden rounded-lg shadow-lg">
                        <img src="{{ Storage::url($photo->image) }}" alt="{{ $photo->caption }}" class="w-full h-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>