<?php

namespace App\Mail;

use App\Models\Donation; // Import model Donation
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DonationSuccess extends Mailable
{
    use Queueable, SerializesModels;

    // Buat properti publik untuk menyimpan data donasi
    public Donation $donation;

    /**
     * Create a new message instance.
     */
    public function __construct(Donation $donation) // Terima data donasi saat Mailable dibuat
    {
        $this->donation = $donation;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Terima Kasih Atas Donasi Anda!', // Judul Email
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.donations.success', // Arahkan ke template markdown kita
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
