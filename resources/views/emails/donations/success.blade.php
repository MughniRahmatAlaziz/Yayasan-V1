<x-mail::message>
# Terima Kasih Atas Kebaikan Anda!

Assalamualaikum Wr. Wb. **{{ $donation->donator_name }}**,

Terima kasih telah memberikan donasi untuk program **{{ $donation->program->title }}**. Uluran tangan Anda sangat berarti bagi kami dan para penerima manfaat.

Berikut adalah detail donasi Anda:
- **Invoice:** {{ $donation->invoice_number }}
- **Jumlah:** Rp {{ number_format($donation->amount, 0, ',', '.') }}
- **Tanggal:** {{ $donation->created_at->format('d F Y') }}

Semoga Allah SWT membalas kebaikan Anda dengan pahala yang berlipat ganda.

<x-mail::button :url="route('home')">
Lihat Program Lainnya
</x-mail::button>

Hormat kami,<br>
{{ config('app.name') }}
</x-mail::message>