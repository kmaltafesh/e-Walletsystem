<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Validate;
use Livewire\Form;

class ForgotPasswordForm extends Form
{
    #[Validate('required|string|email')]
    public string $email = '';

    public function sendResetLink(): void
    {
        Password::sendResetLink([
            'email' => $this->email,
        ]);
    }
}
