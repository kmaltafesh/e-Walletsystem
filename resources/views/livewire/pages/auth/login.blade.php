<div class="min-h-screen flex justify-center items-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4">
    <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg">
        {{-- Header --}}
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">{{ __('Welcome Back') }}</h2>
            <p class="text-gray-500 mt-2">{{ __('Please sign in to your account') }}</p>
        </div>

        {{-- Form --}}
        <form wire:submit.prevent="login" class="space-y-6">
            {{-- Email Field --}}
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />
                <x-text-input 
                    wire:model="form.email" 
                    id="email" 
                    type="email" 
                    class="mt-2 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" 
                    placeholder="example@email.com"
                    required 
                    autofocus 
                    autocomplete="username" 
                />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            {{-- Password Field --}}
            <div>
                <x-input-label for="password" :value="__('Password')" class="text-gray-700 font-medium" />
                <x-text-input 
                    wire:model="form.password" 
                    id="password" 
                    type="password" 
                    class="mt-2 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" 
                    placeholder="••••••••"
                    required 
                    autocomplete="current-password" 
                />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input 
                        wire:model="form.remember" 
                        id="remember" 
                        type="checkbox"
                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >
                    <label for="remember" class="mr-2 block text-sm text-gray-700">
                        {{ __('Remember me') }}
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>

            {{-- Submit Button --}}
            <div>
                <x-primary-button class="w-full justify-center py-3 bg-indigo-600 hover:bg-indigo-700 focus:bg-indigo-700 rounded-lg transition-colors duration-200">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>

            {{-- Register Link --}}
            @if (Route::has('register'))
                <div class="text-center text-sm text-gray-600">
                    {{ __("Don't have an account?") }}
                    <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">
                        {{ __('Sign up') }}
                    </a>
                </div>
            @endif
        </form>
    </div>
</div>