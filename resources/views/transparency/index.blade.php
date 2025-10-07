<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Donatur
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-6">Berikut adalah daftar donatur yang telah berpartisipasi dalam program kebaikan kami. Terima kasih atas kemurahan hati Anda.</p>

                    <div class="space-y-4">
                        @forelse ($donations as $donation)
                            <div class="border p-4 rounded-lg flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-lg">{{ $donation->donator_name }}</p>
                                    <p class="text-sm text-gray-600">Berdonasi untuk program "{{ $donation->program->title }}"</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-green-600">Rp {{ number_format($donation->amount) }}</p>
                                    <p class="text-xs text-gray-400">{{ $donation->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="text-center p-6">
                                <p>Belum ada data donatur yang bisa ditampilkan.</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-8">
                        {{ $donations->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>