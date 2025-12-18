<div class="min-h-screen flex justify-center items-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4">
    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">{{ __('Create Your Account') }}</h2>
            <p class="text-gray-500 mt-2">{{ __('Join us by creating a new account') }}</p>
        </div>

        {{-- Form --}}
        <form wire:submit.prevent="register" class="space-y-6">

            {{-- Full Name --}}
            <div>
                <x-input-label for="name" :value="__('Full Name')" />
                <x-text-input 
                    wire:model="form.name"
                    id="name"
                    type="text"
                    class="mt-2 block w-full"
                    placeholder="John Doe"
                />
                <x-input-error :messages="$errors->get('form.name')" class="mt-2" />
            </div>

            {{-- Email --}}
            <div>
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input 
                    wire:model="form.email"
                    id="email"
                    type="email"
                    class="mt-2 block w-full"
                    placeholder="email@example.com"
                />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            {{-- Phone --}}
            <div>
                <x-input-label for="phone" :value="__('Phone')" />
                <x-text-input 
                    wire:model="form.phone"
                    id="phone"
                    type="text"
                    class="mt-2 block w-full"
                    placeholder="+972 xxxxxxxxx"
                />
                <x-input-error :messages="$errors->get('form.phone')" class="mt-2" />
            </div>

            {{-- Password --}}
            <div>
                <x-input-label for="password" :value="__('Password')" />
                <x-text-input 
                    wire:model="form.password"
                    id="password"
                    type="password"
                    class="mt-2 block w-full"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            {{-- Confirm Password --}}
            <div>
                <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                <x-text-input 
                    wire:model="form.password_confirmation"
                    id="password_confirmation"
                    type="password"
                    class="mt-2 block w-full"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('form.password_confirmation')" class="mt-2" />
            </div>

            {{-- Submit --}}
            <div>
                <x-primary-button class="w-full py-3">
                    {{ __('Create Account') }}
                </x-primary-button>
            </div>

            {{-- Login Link --}}
            <div class="text-center text-sm text-gray-600">
                {{ __('Already have an account?') }}
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                    {{ __('Sign in') }}
                </a>
            </div>

        </form>
    </div>
</div>
