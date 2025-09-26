<nav x-data="{ open: false }" class="bg-gradient-to-r from-rose-50 to-cream-50 dark:from-gray-900 dark:to-gray-800 border-b border-rose-200 dark:border-gray-700 shadow-lg backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex"> 
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group">
                        <div class="flex items-center space-x-3">
                            <div class="relative">
                            
                                     
                                <div class="absolute inset-0 bg-gradient-to-r from-emerald-400 to-teal-500 opacity-0 group-hover:opacity-20 rounded-lg transition-opacity duration-300"></div>
                            </div>
                            <div class="hidden md:block">
                                <h1 class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-teal-600 bg-clip-text text-transparent">
                                    SportLab
                                </h1>
                                <p class="text-xs text-rose-600 dark:text-rose-400 font-medium">Equipment Manager</p>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 
                               {{ request()->routeIs('dashboard') 
                                   ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg shadow-emerald-500/25' 
                                   : 'text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                        </svg>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <x-nav-link :href="route('alat.index')" :active="request()->routeIs('alat.index')"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 
                               {{ request()->routeIs('alat.index') 
                                   ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg shadow-emerald-500/25' 
                                   : 'text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                        </svg>
                        {{ __('Alat') }}
                    </x-nav-link>

                    <x-nav-link :href="route('pinjam.index')" :active="request()->routeIs('pinjam.index')"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium rounded-xl transition-all duration-200 
                               {{ request()->routeIs('pinjam.index') 
                                   ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg shadow-emerald-500/25' 
                                   : 'text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        {{ __('Pinjam') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-rose-200 dark:border-gray-600 text-sm leading-4 font-medium rounded-xl 
                                     text-rose-700 dark:text-rose-300 bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm
                                     hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-rose-50 dark:hover:bg-gray-700 
                                     hover:border-emerald-300 dark:hover:border-emerald-500
                                     focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800
                                     transition-all duration-200 shadow-sm hover:shadow-md">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="hidden md:block text-left">
                                    <div class="text-sm font-medium">{{ Auth::user()->name }}</div>
                                    <div class="text-xs text-rose-500 dark:text-rose-400">{{ Auth::user()->email }}</div>
                                </div>
                            </div>

                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4 transition-transform duration-200" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl border border-rose-200 dark:border-gray-600 overflow-hidden">
                            <div class="px-4 py-3 bg-gradient-to-r from-rose-50 to-cream-50 dark:from-gray-700 dark:to-gray-600 border-b border-rose-200 dark:border-gray-600">
                                <div class="text-sm font-medium text-rose-800 dark:text-rose-200">{{ Auth::user()->name }}</div>
                                <div class="text-xs text-rose-600 dark:text-rose-400">{{ Auth::user()->email }}</div>
                            </div>
                            
                            <x-dropdown-link :href="route('profile.edit')" 
                                class="flex items-center px-4 py-3 text-sm text-rose-700 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400 transition-colors duration-200">
                                <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                {{ __('Profile') }}
                            </x-dropdown-link>

                             Authentication 
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center px-4 py-3 text-sm text-rose-700 dark:text-rose-300 hover:bg-rose-50 dark:hover:bg-gray-700 hover:text-red-600 dark:hover:text-red-400 transition-colors duration-200 border-t border-rose-100 dark:border-gray-600">
                                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" 
                        class="inline-flex items-center justify-center p-2 rounded-xl text-rose-600 dark:text-rose-400 
                               hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-rose-100 dark:hover:bg-gray-700 
                               focus:outline-none focus:bg-rose-100 dark:focus:bg-gray-700 focus:text-emerald-600 dark:focus:text-emerald-400 
                               transition-all duration-200">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 dark:bg-gray-800/95 backdrop-blur-sm border-t border-rose-200 dark:border-gray-600">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                class="flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-200 
                       {{ request()->routeIs('dashboard') 
                           ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg' 
                           : 'text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
                </svg>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('alat.index')" :active="request()->routeIs('alat.index')"
                class="flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-200 
                       {{ request()->routeIs('alat.index') 
                           ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg' 
                           : 'text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                </svg>
                {{ __('Alat') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('pinjam.index')" :active="request()->routeIs('pinjam.index')"
                class="flex items-center px-4 py-3 text-base font-medium rounded-xl transition-all duration-200 
                       {{ request()->routeIs('pinjam.index') 
                           ? 'bg-gradient-to-r from-emerald-500 to-teal-500 text-white shadow-lg' 
                           : 'text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400' }}">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                </svg>
                {{ __('Pinjam') }}
            </x-responsive-nav-link>
        </div>

        <div class="pt-4 pb-1 border-t border-rose-200 dark:border-gray-600 bg-gradient-to-r from-rose-50 to-cream-50 dark:from-gray-700 dark:to-gray-600">
            <div class="px-4 mb-3">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-r from-emerald-400 to-teal-500 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="font-medium text-base text-rose-800 dark:text-rose-200">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-rose-600 dark:text-rose-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-4">
                <x-responsive-nav-link :href="route('profile.edit')"
                    class="flex items-center px-4 py-3 text-base font-medium rounded-xl text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-emerald-600 dark:hover:text-emerald-400 transition-all duration-200">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault(); this.closest('form').submit();"
                            class="flex items-center px-4 py-3 text-base font-medium rounded-xl text-rose-700 dark:text-rose-300 hover:bg-rose-100 dark:hover:bg-gray-700 hover:text-red-600 dark:hover:text-red-400 transition-all duration-200">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
