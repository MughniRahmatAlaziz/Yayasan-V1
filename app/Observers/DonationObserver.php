<?php

namespace App\Observers;

use App\Models\Donation;

class DonationObserver
{
    /**
     * Handle the Donation "created" event.
     */
    public function created(Donation $donation): void
    {
        //
    }

    /**
     * Handle the Donation "updated" event.
     */
    public function updated(Donation $donation): void
    {
        // Jika status diubah menjadi 'success'
        if ($donation->wasChanged('status') && $donation->status === 'success') {
            // Update juga dana terkumpul
            $donation->program->increment('collected_amount', $donation->amount);

            // Jika ada item terkait, update statusnya
            if ($donation->donationItem && $donation->donationItem->status !== 'paid') {
                $donation->donationItem->update(['status' => 'paid']);
            }
        }
    }

    /**
     * Handle the Donation "deleted" event.
     */
    public function deleted(Donation $donation): void
    {
        //
    }

    /**
     * Handle the Donation "restored" event.
     */
    public function restored(Donation $donation): void
    {
        //
    }

    /**
     * Handle the Donation "force deleted" event.
     */
    public function forceDeleted(Donation $donation): void
    {
        //
    }
}
