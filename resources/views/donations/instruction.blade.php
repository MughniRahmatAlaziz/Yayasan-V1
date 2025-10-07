<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 text-center">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 md:p-8">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">Selesaikan Donasi Anda</h2>
                    <p class="text-gray-600 mb-6">Silakan transfer sejumlah persis di bawah ini untuk mempermudah verifikasi.</p>

                    <div class="bg-indigo-50 p-6 rounded-lg border border-indigo-200">
                        <p class="text-lg text-gray-700">Jumlah Donasi:</p>
                        <p class="text-4xl font-bold text-indigo-600 tracking-wider">
                            Rp {{ number_format($donation->amount) }}
                        </p>
                    </div>

                    <div class="mt-8 text-left">
                        <p class="font-semibold mb-4">Silakan transfer ke salah satu rekening berikut:</p>
                        <div class="space-y-4">
                            @foreach($bankAccounts as $bank)
                            <div class="border rounded-lg p-4">
                                <p class="font-bold text-lg">{{ $bank->bank_name }}</p>
                                <p>No. Rekening: <span class="font-mono">{{ $bank->account_number }}</span></p>
                                <p>Atas Nama: {{ $bank->account_holder_name }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-8 text-sm text-gray-500">
                        <p>Setelah melakukan transfer, donasi Anda akan diverifikasi secara manual oleh tim kami dalam 1x24 jam.</p>
                        <p>Terima kasih atas kebaikan Anda!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>