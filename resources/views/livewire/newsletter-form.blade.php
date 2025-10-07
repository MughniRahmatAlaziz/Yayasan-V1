<div>
    <h3 class="text-lg font-semibold text-gray-900">Berlangganan Newsletter Kami</h3>
    <p class="mt-2 text-base text-gray-500">Dapatkan update terbaru mengenai program dan kegiatan kami langsung di email Anda.</p>
    @if ($successMessage)
        <div class="mt-4 p-3 text-sm text-green-700 bg-green-100 rounded-lg">
            {{ $successMessage }}
        </div>
    @else
        <form class="mt-4 sm:flex sm:max-w-md" wire:submit.prevent="subscribe">
            <label for="email-address" class="sr-only">Email address</label>
            <input type="email" wire:model.defer="email" id="email-address" autocomplete="email" required class="w-full min-w-0 px-4 py-2 text-base text-gray-900 placeholder-gray-500 bg-white border border-gray-300 rounded-md shadow-sm appearance-none focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
            <div class="mt-3 rounded-md sm:mt-0 sm:ml-3 sm:flex-shrink-0">
                <button type="submit" class="flex items-center justify-center w-full px-4 py-2 text-base font-medium text-white bg-indigo-600 border border-transparent rounded-md shadow-sm hover:bg-indigo-700">
                    Daftar
                </button>
            </div>
        </form>
        @error('email') <span class="text-red-500 text-sm mt-2">{{ $message }}</span> @enderror
    @endif
</div>