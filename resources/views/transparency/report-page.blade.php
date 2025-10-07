<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Tahunan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-6">Silakan pilih tahun laporan yang ingin Anda unduh. Laporan ini berisi rekapitulasi semua donasi yang telah berhasil kami terima.</p>

                    @if (session('error'))
                        <div class="mb-4 font-medium text-sm text-red-600 bg-red-100 p-4 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('report.annual.download') }}" method="GET">
                        <div class="flex items-center space-x-4">
                            <select name="year" class="block w-full md:w-1/3 rounded-md border-gray-300 shadow-sm">
                                @forelse ($years as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @empty
                                    <option disabled>Belum ada data</option>
                                @endforelse
                            </select>
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-lg">
                                Download Laporan
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>