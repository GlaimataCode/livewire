<?php

namespace App\Livewire\Forms;

use Livewire\Form;
use App\Models\Contact;
use Livewire\Attributes\Validate;

class ContactForm extends Form
{
     #[Validate('required|email:dns|unique:contacts')]
    public $email = '';

    #[Validate('required|min:3')]
    public $subject = '';

    #[Validate('required|min:3')]
    public $message = '';

    public function store(){
         $this->validate();

        Contact::create($this->all());

        // Reset form fields after submission
        $this->reset();
    }
}
