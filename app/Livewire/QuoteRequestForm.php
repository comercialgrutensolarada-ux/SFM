<?php

namespace App\Livewire;

use App\Models\QuoteRequest;
use App\Models\Service;
use Livewire\Component;
use Livewire\Attributes\Validate;

class QuoteRequestForm extends Component
{
    #[Validate('required|string|min:3|max:100')]
    public $company_name = '';

    #[Validate('required|string|min:3|max:100')]
    public $contact_name = '';

    #[Validate('required|email')]
    public $email = '';

    #[Validate('required|string|min:10|regex:/^[\d\s\-\+$$$$]+$/')]
    public $phone = '';

  
    #[Validate('required|exists:services,id')]
    public $service_id = '';

    #[Validate('string|max:2000')]
    public $description = '';

    public $submitted = false;

    public function submit()
    {
        $this->validate();

        try {
            QuoteRequest::create([
                'company_name' => $this->company_name,
                'contact_name' => $this->contact_name,
                'email' => $this->email,
                'phone' => $this->phone,
                'service_id' => $this->service_id,
                'description' => $this->description,
                'ip_address' => request()->ip(),
            ]);

            $this->reset();
            $this->submitted = true;
        } catch (\Exception $e) {
            session()->flash('error', 'Es gab einen Fehler. Bitte versuchen Sie es später erneut.');
        }
    }

    public function render()
    {
        return view('livewire.quote-request-form', [
            'services' => Service::where('is_active', true)->orderBy('order')->get(),
        ]);
    }
}
