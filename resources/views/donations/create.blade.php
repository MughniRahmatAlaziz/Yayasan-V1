<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8" x-data="{ donation_type: 'one_time' }">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Formulir Donasi: {{ $program->title }}</h2>

                    <form action="{{ route('donations.store', $program) }}" method="POST">
                        @csrf
                        @if($item)
                            <input type="hidden" name="donation_item_id" value="{{ $item->id }}">
                        @endif
                        {{-- TAMBAHKAN PILIHAN TIPE DONASI --}}
                        <div class="flex space-x-4">
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="donation_type" name="donation_type" value="one_time" checked>
                                <span class="ml-2">Donasi Sekali</span>
                            </label>

                            {{-- Opsi ini hanya muncul jika user sudah login --}}
                            @auth
                            <label class="inline-flex items-center">
                                <input type="radio" x-model="donation_type" name="donation_type" value="recurring">
                                <span class="ml-2">Donasi Rutin Bulanan</span>
                            </label>
                            @endauth
                        </div>

                        {{-- NOTIFIKASI UNTUK DONASI RUTIN --}}
                        <div x-show="donation_type === 'recurring'" x-transition class="p-4 mb-4 mt-4 text-sm text-blue-700 bg-blue-100 rounded-lg">
                            Donasi rutin hanya tersedia untuk pengguna yang login dan menggunakan pembayaran Kartu Kredit.
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label for="amount" class="block font-medium text-sm text-gray-700">Jumlah Donasi (Rp)</label>
                                <input type="number" name="amount" id="amount" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm @if($program->fixed_amount || $item) bg-gray-100 @endif" 
                                    value="{{ $program->fixed_amount ?? ($item->amount ?? old('amount')) }}"
                                    @if($program->fixed_amount || $item) readonly @endif
                                    required>
                                @error('amount')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            {{-- Untuk Nama --}}
                            <div>
                                <label for="donator_name" class="block font-medium text-sm text-gray-700">Nama Anda</label>
                                <input type="text" name="donator_name" id="donator_name" value="{{ auth()->user()->name ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @error('donator_name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Untuk Email --}}
                            <div>
                                <label for="donator_email" class="block font-medium text-sm text-gray-700">Email Anda</label>
                                <input type="email" name="donator_email" id="donator_email" value="{{ auth()->user()->email ?? '' }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                                @error('donator_email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="note" class="block font-medium text-sm text-gray-700">Doa atau Catatan (Opsional)</label>
                                <textarea name="note" id="note" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                            </div>
                        </div>
                            
                        <div class="mt-4">
                            <label for="is_anonymous" class="inline-flex items-center">
                                <input id="is_anonymous" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="is_anonymous" value="1">
                                <span class="ml-2 text-sm text-gray-600">Sembunyikan nama saya (Donasi sebagai Hamba Allah)</span>
                            </label>
                        </div>

                        {{-- Pilihan Metode Pembayaran --}}
                            <div class="mt-6">
                                <label class="block font-medium text-sm text-gray-700 mb-2">Pilih Metode Pembayaran</label>
                                <div class="space-y-2">
                                    <label class="flex items-center p-4 border rounded-lg cursor-pointer has-[:checked]:bg-indigo-50 has-[:checked]:border-indigo-200">
                                        <input type="radio" x-model="payment_method" name="payment_method" value="midtrans" class="h-4 w-4 text-indigo-600">
                                        <span class="ml-3 font-medium">Pembayaran Instan (QRIS, e-Wallet, Virtual Account)</span>
                                    </label>
                                    <label class="flex items-center p-4 border rounded-lg cursor-pointer has-[:checked]:bg-indigo-50 has-[:checked]:border-indigo-200">
                                        <input type="radio" x-model="payment_method" name="payment_method" value="manual_transfer" class="h-4 w-4 text-indigo-600">
                                        <span class="ml-3 font-medium">Transfer Bank Manual</span>
                                    </label>
                                </div>
                            </div>
                        <div class="mt-8">
                            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-8 rounded-lg text-xl">
                                Lanjutkan Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>