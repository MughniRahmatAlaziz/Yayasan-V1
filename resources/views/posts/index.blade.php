<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Berita & Kegiatan</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-8">
                @forelse ($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-2xl font-bold"><a href="{{ route('posts.show', $post) }}" class="hover:text-blue-600">{{ $post->title }}</a></h3>
                        <p class="text-sm text-gray-500 mt-2">Dipublikasikan pada {{ $post->published_at->format('d F Y') }}</p>
                        <div class="mt-4 text-gray-700">
                            {{ Str::limit(strip_tags($post->content), 200) }}
                        </div>
                    </div>
                @empty
                    <p>Belum ada berita yang dipublikasikan.</p>
                @endforelse
            </div>
             <div class="mt-8">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>