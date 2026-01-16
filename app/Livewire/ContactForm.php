<?php

namespace App\Livewire;

use App\Models\ContactSubmission;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\Attributes\Validate;

class ContactForm extends Component
{
    #[Validate('required|string|min:3|max:100')]
    public $name = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('required|string|min:10|regex:/^[\d\s\-\+$$$$]+$/')]
    public $phone = '';

    #[Validate('required|string|min:3|max:100')]
    public $subject = '';

    #[Validate('required|string|min:10|max:5000')]
    public $message = '';

    public $submitted = false;

    public function submit()
    {
        $this->validate();

        try {
            ContactSubmission::create([
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'subject' => $this->subject,
                'message' => $this->message,
                'ip_address' => request()->ip(),
            ]);

            // Reset form
            $this->reset();
            $this->submitted = true;

            // Hide success message after 5 seconds
            $this->dispatch('close-success-message');
        } catch (\Exception $e) {
            session()->flash('error', 'Es gab einen Fehler beim Senden Ihrer Nachricht. Bitte versuchen Sie es später erneut.');
        }
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
