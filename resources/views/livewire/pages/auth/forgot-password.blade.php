<div class="min-h-screen flex justify-center items-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4">
    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">{{ __('Forgot Password') }}</h2>
            <p class="text-gray-500 mt-2">
                {{ __('Enter your email and we will send you a password reset link') }}
            </p>
        </div>

        {{-- Status Message --}}
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600 text-center">
                {{ session('status') }}
            </div>
        @endif

        {{-- Form --}}
        <form wire:submit.prevent="sendResetLink" class="space-y-6">

            {{-- Email Field --}}
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />

                <x-text-input 
                    wire:model="email"
                    id="email"
                    type="email"
                    class="mt-2 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="example@email.com"
                    required
                />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            {{-- Submit Button --}}
            <div>
                <x-primary-button 
                    class="w-full justify-center py-3 bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 rounded-lg transition-colors duration-200">
                    {{ __('Send Reset Link') }}
                </x-primary-button>
            </div>

            {{-- Login Link --}}
            <div class="text-center text-sm text-gray-600">
                {{ __('Remember your password?') }}
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                    {{ __('Sign in') }}
                </a>
            </div>

        </form>
    </div>
</div>
