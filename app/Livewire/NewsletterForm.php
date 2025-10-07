<?php

namespace App\Livewire;

use App\Models\Subscriber;
use Livewire\Component;

class NewsletterForm extends Component
{
    public $email = '';
    public $successMessage = '';

    public function subscribe()
    {
        $this->validate([
            'email' => 'required|email|unique:subscribers,email'
        ]);

        Subscriber::create(['email' => $this->email]);

        $this->reset('email');
        $this->successMessage = 'Terima kasih telah berlangganan!';
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}
