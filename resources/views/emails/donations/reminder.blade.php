<x-mail::message>
# Pengingat Donasi Rutin

Assalamualaikum Wr. Wb. **{{ $subscription->user->name }}**,

Sesuai dengan komitmen Anda, bulan ini telah tiba waktunya untuk menunaikan donasi rutin untuk program **{{ $subscription->program->title }}**.

Klik tombol di bawah untuk melanjutkan donasi sebesar **Rp {{ number_format($subscription->amount, 0, ',', '.') }}**.

<x-mail::button :url="route('donations.create', $subscription->program)">
Lanjutkan Donasi
</x-mail::button>

Terima kasih atas konsistensi Anda dalam berbuat kebaikan. Semoga menjadi amal yang tak terputus.

Hormat kami,<br>
{{ config('app.name') }}
</x-mail::message>