<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:p-8">
                <h1 class="text-4xl font-bold text-gray-900">{{ $post->title }}</h1>
                <p class="text-gray-500 mt-2 mb-6">Dipublikasikan pada {{ $post->published_at->format('d F Y') }}</p>
                @if ($post->image)
                    <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full rounded-lg mb-6">
                @endif
                <div class="prose max-w-none text-gray-800">
                    {!! $post->content !!}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>