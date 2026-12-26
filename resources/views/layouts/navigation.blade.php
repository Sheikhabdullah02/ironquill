<nav x-data="{ open: false }"
     class="relative z-50 bg-white/80 backdrop-blur border-b border-gray-100 dark:bg-slate-900/80 dark:border-slate-800 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('posts.index') }}" class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white font-bold shadow">
                            I
                        </div>
                        <div class="hidden sm:block">
                            <div class="font-bold text-gray-900 dark:text-white">Ironquill</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">A secure Laravel blog</div>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:flex space-x-8 ms-10">
                    <x-nav-link :href="route('posts.index')" :active="request()->routeIs('posts.*')">
                        Posts
                    </x-nav-link>

                    <x-nav-link :href="route('search')" :active="request()->routeIs('search')">
                        Search
                    </x-nav-link>

                    @auth
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                            Profile
                        </x-nav-link>

                        @can('admin')
                            <x-nav-link :href="route('admin')" :active="request()->routeIs('admin')">
                                Admin
                            </x-nav-link>
                        @endcan
                    @endauth
                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <!-- Dark mode toggle -->
                <button @click="darkMode = !darkMode"
                        class="px-3 py-2 rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-sm dark:bg-slate-800 dark:text-white dark:border-slate-700">
                    <span x-show="!darkMode">🌙</span>
                    <span x-show="darkMode">☀️</span>
                </button>

                @auth
                    <div class="relative z-50">
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button class="inline-flex items-center gap-3 px-3 py-2 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 transition shadow-sm dark:bg-slate-800 dark:border-slate-700">
                                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center text-white font-bold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </div>

                                    <div class="text-left">
                                        <div class="text-sm font-semibold text-gray-800 dark:text-white leading-tight">
                                            {{ Auth::user()->name }}
                                        </div>
                                        <div class="text-xs text-gray-500 dark:text-gray-400 leading-tight">
                                            {{ Auth::user()->email }}
                                        </div>
                                    </div>

                                    <svg class="h-4 w-4 text-gray-500 dark:text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.24 4.5a.75.75 0 01-1.08 0l-4.24-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link :href="route('dashboard')">
                                    Dashboard
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('posts.index')">
                                    Posts
                                </x-dropdown-link>

                                <x-dropdown-link :href="route('profile.edit')">
                                    Profile
                                </x-dropdown-link>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();">
                                        Log Out
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="space-x-3">
                        <a href="{{ route('login') }}"
                           class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50 dark:text-white dark:border-slate-700 dark:bg-slate-800">
                            Login
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-lg bg-blue-600 text-sm text-white hover:bg-blue-500">
                            Register
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>