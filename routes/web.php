<?php

use App\Livewire\Customer\CustomerPanel;
use App\Livewire\Customer\CustomerTransfer;
use App\Livewire\Pages\Auth\ForgotPassword;
use App\Livewire\Pages\Auth\Login;
use App\Livewire\Pages\Auth\Register;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::get('/', function () {
    return view('welcome');
})->name('home');
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');


// صفحات الضيوف
Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');

    // ← هنا كان الخطأ: كنت كاتب name('login')
    Route::get('register', Register::class)->name('register');
        Route::get('forgot-password', ForgotPassword::class)->name('password.request');

});



Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/customer-panel'); // تحويل بعد التفعيل
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function () {
    request()->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification email sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');



// صفحات المستخدمين المسجلين
Route::middleware(['auth',])->group(function () {
    Route::get('/customer-panel', CustomerPanel::class)->name('customer.panel');
    Route::get('/customer-transfer', CustomerTransfer::class)->name('customer.transfer');

    Route::post('/logout', function () {
        Auth::logout();
        return redirect('/login');
    })->name('logout');
});







