<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-rose-50 via-orange-50 to-amber-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 p-6">
        
        <!-- Decorative Elements -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-gradient-to-br from-rose-200 to-orange-200 rounded-full opacity-60 animate-pulse"></div>
        <div class="absolute bottom-10 right-10 w-16 h-16 bg-gradient-to-br from-emerald-200 to-teal-200 rounded-full opacity-50 animate-pulse delay-1000"></div>
        <div class="absolute top-1/3 right-20 w-12 h-12 bg-gradient-to-br from-amber-200 to-orange-200 rounded-full opacity-40 animate-pulse delay-500"></div>
        
        <!-- Card Login -->
        <div class="w-full max-w-lg bg-white/90 dark:bg-gray-900/90 backdrop-blur-sm rounded-3xl shadow-2xl border border-rose-100 dark:border-gray-700 p-12 animate-fade-in relative overflow-hidden">
            
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-gradient-to-br from-rose-50/50 to-orange-50/30 dark:from-gray-800/50 dark:to-gray-700/30"></div>
            <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-emerald-100/30 to-transparent rounded-full transform translate-x-16 -translate-y-16"></div>
            
            <div class="relative z-10">
                <!-- Logo / Title -->
                <div class="text-center mb-10">
                    <div class="w-20 h-20 mx-auto flex items-center justify-center rounded-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-4xl shadow-lg mb-4 transform hover:scale-105 transition-transform duration-300">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Welcome Back</h1>
                    <p class="text-base text-gray-600 dark:text-gray-400">Please sign in to continue to your dashboard</p>
                </div>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4 text-sm text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-900/20 p-3 rounded-xl border border-emerald-200 dark:border-emerald-800" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-7">
                    @csrf

                    <!-- Email Address -->
                    <div class="space-y-2">
                        <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 dark:text-gray-300 font-semibold flex items-center gap-2" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                </svg>
                            </div>
                            <x-text-input id="email" class="block w-full pl-12 pr-4 py-4 rounded-xl border-2 border-rose-200 dark:border-gray-600 bg-rose-50/50 dark:bg-gray-800 dark:text-white focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 dark:focus:ring-emerald-900/30 transition-all duration-300 placeholder-gray-400" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="Enter your email address" />
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500 dark:text-red-400 text-sm" />
                    </div>

                    <!-- Password -->
                    <div class="space-y-2">
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 dark:text-gray-300 font-semibold flex items-center gap-2" />
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <x-text-input id="password" class="block w-full pl-12 pr-4 py-4 rounded-xl border-2 border-rose-200 dark:border-gray-600 bg-rose-50/50 dark:bg-gray-800 dark:text-white focus:border-emerald-400 focus:ring-4 focus:ring-emerald-100 dark:focus:ring-emerald-900/30 transition-all duration-300 placeholder-gray-400" type="password" name="password" required autocomplete="current-password" placeholder="Enter your password" />
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500 dark:text-red-400 text-sm" />
                    </div>

                    <!-- Remember Me + Forgot -->
                    <div class="flex items-center justify-between text-sm pt-2">
                        <label for="remember_me" class="flex items-center text-gray-600 dark:text-gray-400 cursor-pointer group">
                            <input id="remember_me" type="checkbox" class="rounded border-2 border-rose-300 dark:border-gray-600 text-emerald-600 focus:ring-emerald-500 focus:ring-2 transition-all duration-200">
                            <span class="ml-3 group-hover:text-gray-800 dark:group-hover:text-gray-200 transition-colors">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300 font-medium transition-colors duration-200 hover:underline" href="{{ route('password.request') }}">
                                {{ __('Forgot password?') }}
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <x-primary-button class="w-full py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-semibold text-lg shadow-lg transition-all duration-300 transform hover:scale-[1.02] hover:shadow-xl focus:ring-4 focus:ring-emerald-200 dark:focus:ring-emerald-800">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            {{ __('Sign In') }}
                        </x-primary-button>
                    </div>

                    <!-- Additional Links -->
                    <div class="text-center pt-6 border-t border-rose-100 dark:border-gray-700">
                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                            Don't have an account? 
                            <a href="#" class="text-emerald-600 hover:text-emerald-800 dark:text-emerald-400 dark:hover:text-emerald-300 font-medium transition-colors duration-200 hover:underline">
                                Sign up here
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Custom Animations --}}
    <style>
        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(30px) scale(0.95); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
            }
        }
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }
        
        @keyframes pulse {
            0%, 100% { 
                transform: scale(1); 
                opacity: 0.6; 
            }
            50% { 
                transform: scale(1.05); 
                opacity: 0.8; 
            }
        }
        
        .animate-pulse {
            animation: pulse 3s ease-in-out infinite;
        }
        
        .delay-500 {
            animation-delay: 0.5s;
        }
        
        .delay-1000 {
            animation-delay: 1s;
        }
    </style>
</x-guest-layout>
