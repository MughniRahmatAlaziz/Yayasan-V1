<?php

namespace App\Console\Commands;

use App\Mail\DonationReminder;
use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendDonationReminders extends Command
{
    protected $signature = 'app:send-donation-reminders';
    protected $description = 'Cari donasi rutin yang jatuh tempo dan kirim email pengingat.';

    public function handle()
    {
        $this->info('Mencari donasi rutin yang jatuh tempo...');

        $dueSubscriptions = Subscription::where('status', 'active')
            ->whereDate('next_charge_date', '<=', today())
            ->get();

        if ($dueSubscriptions->isEmpty()) {
            $this->info('Tidak ada donasi rutin yang jatuh tempo hari ini.');
            return;
        }

        $this->info("Ditemukan {$dueSubscriptions->count()} donasi yang jatuh tempo. Mengirim email...");

        foreach ($dueSubscriptions as $subscription) {
            Mail::to($subscription->user->email)->send(new DonationReminder($subscription));

            // Update tanggal tagihan berikutnya ke 1 bulan dari sekarang
            $subscription->update([
                'next_charge_date' => now()->addMonth()
            ]);

            $this->info("Email terkirim ke: {$subscription->user->email}");
        }

        $this->info('Semua email pengingat berhasil dikirim.');
    }
}
