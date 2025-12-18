<?php

namespace App\Livewire\Pages\Auth;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class Register extends Component
{
    public $form = [
        'name' => '',
        'email' => '',
        'phone' => '',
        'password' => '',
        'password_confirmation' => '',
    ];

    public function register()
    {
        $this->validate([
        'form.name' => 'required|string|max:255|unique:users,name',
        'form.email' => 'required|email|unique:users,email',
        'form.phone' => 'required|unique:users,phone',
        'form.password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $this->form['name'],
        'email' => $this->form['email'],
        'phone' => $this->form['phone'],
        'password' => Hash::make($this->form['password']),
        'role' => 'customer', // مثال لإعطاء الدور تلقائيًا
    ]);
        event(new Registered($user)); // ← إرسال بريد التفعيل تلقائياً


        // إضافة الدور
        // تسجيل دخول المستخدم بعد التسجيل (اختياري)

        return redirect()->route('customer.panel');
    }

    public function render()
    {
        return view('livewire.pages.auth.register');
    }
}
