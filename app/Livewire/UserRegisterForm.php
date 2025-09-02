<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Hash;

class UserRegisterForm extends Component
{
    use WithFileUploads;

public $title = 'Create New User';

    #[Validate('required|min:3')]
    public $name = '';

    #[Validate('required|min:3')]
    public $email = '';

    #[Validate('required|min:3')]
    public $password = '';

    #[Validate('image|max:5000')] // 5MB Max
    public $avatar = null;

    public function createNewUser()
    {
        $validated = $this->validate();


        if ($this->avatar) {
            $validated['avatar'] = $this->avatar->store('avatar', 'public');
        }

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'avatar' => $validated['avatar']
        ]);

        $this->reset();

        session()->flash('sucess', 'User created successfully.');

        $this->dispatch('user-created'); // Notify other components
    }

    public function render()
    {
        return view('livewire.user-register-form');
    }
}
