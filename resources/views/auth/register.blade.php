<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-rose-50 via-orange-50 to-amber-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 p-6">
        
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-20 left-20 w-32 h-32 bg-gradient-to-br from-rose-200/30 to-orange-200/30 rounded-full blur-xl"></div>
            <div class="absolute bottom-20 right-20 w-40 h-40 bg-gradient-to-br from-emerald-200/30 to-teal-200/30 rounded-full blur-xl"></div>
            <div class="absolute top-1/2 left-10 w-24 h-24 bg-gradient-to-br from-amber-200/20 to-orange-200/20 rounded-full blur-lg"></div>
        </div>
        
        <div class="relative w-full max-w-2xl bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm rounded-3xl shadow-2xl border border-rose-100/50 dark:border-gray-700 p-14 animate-fade-in">
            
             <div class="text-center mb-12">
                <div class="w-20 h-20 mx-auto flex items-center justify-center rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 text-white text-4xl shadow-lg transform hover:scale-105 transition-transform duration-300">
                    <svg class="w-10 h-10" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="mt-6 text-4xl font-extrabold bg-gradient-to-r from-emerald-700 to-teal-700 bg-clip-text text-transparent">Buat Akun Baru</h2>
                <p class="text-lg text-rose-600/80 dark:text-rose-400/80 mt-3">Isi data berikut untuk mendaftar</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-8">
                @csrf
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <x-input-label for="name" :value="__('Name')" class="text-emerald-700 dark:text-emerald-300 font-medium" />
                    <x-text-input id="name" class="block mt-2 w-full pl-12 rounded-2xl border-rose-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-emerald-500 focus:ring focus:ring-emerald-300/50 transition text-lg py-4 bg-rose-50/50" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-rose-600 dark:text-rose-400" />
                </div>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                    </div>
                    <x-input-label for="email" :value="__('Email')" class="text-emerald-700 dark:text-emerald-300 font-medium" />
                    <x-text-input id="email" class="block mt-2 w-full pl-12 rounded-2xl border-rose-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-emerald-500 focus:ring focus:ring-emerald-300/50 transition text-lg py-4 bg-rose-50/50" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-600 dark:text-rose-400" />
                </div>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <x-input-label for="password" :value="__('Password')" class="text-emerald-700 dark:text-emerald-300 font-medium" />
                    <x-text-input id="password" class="block mt-2 w-full pl-12 rounded-2xl border-rose-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-emerald-500 focus:ring focus:ring-emerald-300/50 transition text-lg py-4 bg-rose-50/50" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-600 dark:text-rose-400" />
                </div>

                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-emerald-700 dark:text-emerald-300 font-medium" />
                    <x-text-input id="password_confirmation" class="block mt-2 w-full pl-12 rounded-2xl border-rose-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-emerald-500 focus:ring focus:ring-emerald-300/50 transition text-lg py-4 bg-rose-50/50" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-rose-600 dark:text-rose-400" />
                </div>

                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-rose-600/80 dark:text-rose-400/80 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200">
                        Sudah punya akun? Login
                    </a>
                    <x-primary-button class="py-4 px-8 text-lg rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-teal-600 hover:to-emerald-600 text-white font-semibold shadow-xl transition-all duration-300 transform hover:scale-[1.03] hover:shadow-2xl">
                        {{ __('Register') }}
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
