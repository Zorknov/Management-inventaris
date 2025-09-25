<x-guest-layout>
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-br from-white via-gray-100 to-gray-200 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900 p-6">
        
        <!-- Card Register -->
        <div class="w-full max-w-2xl bg-white dark:bg-gray-900 rounded-3xl shadow-2xl border border-gray-100 dark:border-gray-700 p-14 animate-fade-in">
            
            <!-- Header -->
            <div class="text-center mb-12">
                <div class="w-20 h-20 mx-auto flex items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 text-white text-4xl shadow-lg">
                    📝
                </div>
                <h2 class="mt-6 text-4xl font-extrabold text-gray-900 dark:text-white">Buat Akun Baru</h2>
                <p class="text-lg text-gray-500 dark:text-gray-400 mt-3">Isi data berikut untuk mendaftar</p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-8">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="name" class="block mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring focus:ring-indigo-300 transition text-lg py-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-pink-600 dark:text-pink-400" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="email" class="block mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring focus:ring-indigo-300 transition text-lg py-3" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-pink-600 dark:text-pink-400" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="password" class="block mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring focus:ring-indigo-300 transition text-lg py-3" type="password" name="password" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-pink-600 dark:text-pink-400" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-700 dark:text-gray-300 font-medium" />
                    <x-text-input id="password_confirmation" class="block mt-2 w-full rounded-2xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-white focus:border-indigo-500 focus:ring focus:ring-indigo-300 transition text-lg py-3" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-pink-600 dark:text-pink-400" />
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-between pt-4">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                        Sudah punya akun? Login
                    </a>
                    <x-primary-button class="py-4 px-8 text-lg rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-blue-600 hover:to-indigo-600 text-white font-semibold shadow-xl transition transform hover:scale-[1.03]">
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
