<?php

namespace App\Livewire\Pages\Auth;

use Livewire\Component;

use App\Livewire\Forms\LoginForm;

class Login extends Component
{
    public LoginForm $form;

    // تأكد أن الـ method عامة (public)
    public function login()
    {
        $this->form->validate();
        
        $this->form->authenticate();

        session()->regenerate();

        return redirect()->intended('/customer-panel');
    }

    public function render()
    {
        return view('livewire.pages.auth.login');
    }
}