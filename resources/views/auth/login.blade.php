<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-white via-gray-100 to-gray-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 p-6">
        
        <!-- Card Login -->
        <div class="w-full max-w-lg bg-white dark:bg-gray-900 rounded-2xl shadow-2xl border border-gray-100 dark:border-gray-700 p-12 animate-fade-in">
            
            <!-- Logo / Title -->
            <div class="text-center mb-10">
                <div class="w-16 h-16 mx-auto flex items-center justify-center rounded-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white text-3xl shadow-md">
                    🔐
                </div>
                <p class="text-base text-gray-500 dark:text-gray-400 mt-2">Please sign in to continue</p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-sm text-green-600 dark:text-green-400" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-7">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="email" class="block mt-2 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-blue-500 focus:ring focus:ring-blue-300 transition" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-600 dark:text-pink-400" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="password" class="block mt-2 w-full rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-blue-500 focus:ring focus:ring-blue-300 transition" type="password" name="password" required autocomplete="current-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-600 dark:text-pink-400" />
                </div>

                <!-- Remember Me + Forgot -->
                <div class="flex items-center justify-between text-sm">
                    <label for="remember_me" class="flex items-center text-gray-600 dark:text-gray-400">
                        <input id="remember_me" type="checkbox" class="rounded border-gray-300 dark:border-gray-700 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2">{{ __('Remember me') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 font-medium transition" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <div>
                    <x-primary-button class="w-full py-3.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-indigo-600 hover:to-blue-600 text-white font-semibold shadow-lg transition transform hover:scale-[1.03]">
                        {{ __('Log in') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    {{-- Custom Animation --}}
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fadeIn 0.9s ease-out;
        }
    </style>
</x-guest-layout>
