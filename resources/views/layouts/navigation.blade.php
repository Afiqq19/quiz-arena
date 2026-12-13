<nav x-data="{ open: false }" @keydown.escape.window="open = false" class="glass-panel border-b border-white/10 sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 sm:h-20">
            <div class="flex items-center min-w-0">
                <!-- Logo -->
                <div class="shrink-0 flex items-center gap-2.5 sm:gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 sm:gap-3 group">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-fuchsia-600 to-blue-600 flex items-center justify-center shadow-lg shadow-fuchsia-500/30 group-hover:scale-105 transition-transform">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        </div>
                        <span class="font-black text-lg sm:text-2xl tracking-tight text-white">QUIZ<span class="text-fuchsia-500">ARENA</span></span>
                    </a>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex md:items-center md:space-x-2 lg:space-x-3 md:ms-8">
                    @auth
                        <a href="{{ route('dashboard') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                            {{ __('Dasbor') }}
                        </a>

                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.leaderboard') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.leaderboard') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Papan Peringkat') }}
                            </a>
                            <a href="{{ route('quizzes.index') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('quizzes.*') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Kelola Kuis') }}
                            </a>
                            <a href="{{ route('admin.users.index') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.users.*') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Pemain') }}
                            </a>
                            <a href="{{ route('admin.attempts.index') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.attempts.*') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Histori Pengerjaan') }}
                            </a>
                            <a href="{{ route('admin.backup.index') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.backup.*') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Backup') }}
                            </a>
                        @else
                            <a href="{{ route('leaderboard') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('leaderboard') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Papan Peringkat') }}
                            </a>
                            <a href="{{ route('quiz.history') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('quiz.history') ? 'bg-fuchsia-500/15 text-white border border-fuchsia-400/30 shadow-sm' : 'text-gray-300 hover:text-white hover:bg-white/5 border border-transparent' }}">
                                {{ __('Histori Kuis Saya') }}
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Settings Dropdown (Desktop) -->
            <div class="hidden md:flex md:items-center md:ms-4">
                @auth
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3.5 py-2 border border-white/10 text-sm leading-4 font-medium rounded-full text-white bg-gray-900/50 hover:bg-white/10 focus:outline-none transition-all duration-300 backdrop-blur-md shadow-lg shadow-black/20 group">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-7 h-7 rounded-full mr-2 object-cover border border-white/20 shadow-sm transition-transform group-hover:scale-110" referrerpolicy="no-referrer">
                            @else
                                <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-fuchsia-500 to-blue-500 mr-2 flex items-center justify-center text-[10px] font-bold text-white border border-white/20 shadow-sm transition-transform group-hover:scale-110">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <div class="font-semibold max-w-[140px] truncate">{{ Auth::user()->name }}</div>
                            <x-rank-badge :streak="Auth::user()->room_streak" />

                            <div class="ms-2 transition-transform duration-300 group-hover:rotate-180">
                                <svg class="fill-current h-4 w-4 text-gray-400 group-hover:text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-gray-900/95 backdrop-blur-xl text-white rounded-2xl border border-white/10 shadow-[0_10px_40px_rgba(0,0,0,0.5)] overflow-hidden py-2 mt-1">
                            <x-dropdown-link :href="route('profile.edit')" class="hover:bg-white/5 focus:bg-white/5 text-gray-300 hover:text-white transition-all flex items-center gap-3 px-5 py-2.5">
                                <svg class="w-5 h-5 text-gray-400 group-hover:text-fuchsia-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                {{ __('Profil Saya') }}
                            </x-dropdown-link>

                            <div class="border-t border-white/5 my-1"></div>

                            <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="hover:bg-red-500/10 focus:bg-red-500/10 text-gray-300 hover:text-red-400 transition-all flex items-center gap-3 px-5 py-2.5 group">
                                    <svg class="w-5 h-5 text-gray-400 group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    {{ __('Keluar') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
                @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="text-sm text-gray-300 hover:text-white transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 rounded-full font-bold text-xs bg-gradient-to-r from-fuchsia-600 to-blue-600 hover:from-fuchsia-500 hover:to-blue-500 text-white shadow-lg transition-all hover:scale-105 active:scale-95">Daftar</a>
                </div>
                @endauth
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center md:hidden">
                <button type="button"
                        @click="open = ! open"
                        aria-label="Toggle Menu"
                        class="inline-flex items-center justify-center w-10 h-10 rounded-xl bg-white/5 border border-white/10 text-gray-200 hover:text-white hover:bg-white/10 focus:outline-none transition-all active:scale-95">
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Modern Mobile Slide-Over Glass Sidebar Drawer -->
    <template x-teleport="body">
        <div x-show="open"
             style="display: none; z-index: 999;"
             class="fixed inset-0 md:hidden">
            <!-- Backdrop -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="open = false"
                 class="fixed inset-0 bg-black/70 backdrop-blur-sm"></div>

            <!-- Slide-over Panel -->
            <aside x-show="open"
                   x-transition:enter="transition ease-out duration-250 transform"
                   x-transition:enter-start="translate-x-full"
                   x-transition:enter-end="translate-x-0"
                   x-transition:leave="transition ease-in duration-200 transform"
                   x-transition:leave-start="translate-x-0"
                   x-transition:leave-end="translate-x-full"
                   class="fixed inset-y-0 right-0 w-[84%] max-w-sm bg-slate-950/95 backdrop-blur-2xl border-l border-white/10 shadow-2xl flex flex-col justify-between overflow-y-auto">

                <div class="p-5 space-y-5">
                    <!-- Drawer Header -->
                    <div class="flex items-center justify-between pb-4 border-b border-white/10">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-fuchsia-600 to-blue-600 flex items-center justify-center shadow-lg shadow-fuchsia-500/30">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <div>
                                <span class="font-black text-lg tracking-tight text-white block leading-none">QUIZ<span class="text-fuchsia-500">ARENA</span></span>
                                <span class="text-[10px] uppercase tracking-widest text-gray-400 font-bold">Navigasi</span>
                            </div>
                        </div>
                        <button type="button"
                                @click="open = false"
                                class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 text-gray-300 hover:text-white hover:bg-white/10 flex items-center justify-center transition-all active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <!-- User Profile Card -->
                    @auth
                    <div class="rounded-2xl bg-gradient-to-br from-white/10 via-white/5 to-transparent border border-white/10 p-4 flex items-center gap-3.5">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-12 h-12 rounded-2xl object-cover border border-white/20 shadow-md flex-shrink-0" referrerpolicy="no-referrer">
                        @else
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-fuchsia-500 to-blue-500 flex items-center justify-center text-base font-black text-white border border-white/20 shadow-md flex-shrink-0">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <p class="font-bold text-sm text-white truncate">{{ Auth::user()->name }}</p>
                                <span class="text-[10px] uppercase tracking-wider font-black px-2 py-0.5 rounded-md {{ Auth::user()->role === 'admin' ? 'bg-fuchsia-500/25 text-fuchsia-300 border border-fuchsia-400/30' : 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/30' }}">
                                    {{ Auth::user()->role === 'admin' ? 'Admin' : 'Pemain' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-400 truncate mt-0.5">{{ Auth::user()->email }}</p>
                        </div>
                    </div>

                    <!-- Navigation Pills -->
                    <div class="space-y-1.5">
                        <p class="px-2 text-[10px] font-bold uppercase tracking-widest text-gray-500 mb-2">Menu Utama</p>

                        @php
                            $mobileLinks = [
                                [
                                    'label' => 'Dashboard',
                                    'route' => route('dashboard'),
                                    'active' => request()->routeIs('dashboard') || request()->routeIs('admin.dashboard'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />',
                                ],
                            ];

                            if (auth()->user()->role === 'admin') {
                                $mobileLinks[] = [
                                    'label' => 'Papan Peringkat',
                                    'route' => route('admin.leaderboard'),
                                    'active' => request()->routeIs('admin.leaderboard'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />',
                                ];
                                $mobileLinks[] = [
                                    'label' => 'Kelola Kuis',
                                    'route' => route('quizzes.index'),
                                    'active' => request()->routeIs('quizzes.*'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />',
                                ];
                                $mobileLinks[] = [
                                    'label' => 'Pemain',
                                    'route' => route('admin.users.index'),
                                    'active' => request()->routeIs('admin.users.*'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />',
                                ];
                                $mobileLinks[] = [
                                    'label' => 'Histori Pengerjaan',
                                    'route' => route('admin.attempts.index'),
                                    'active' => request()->routeIs('admin.attempts.*'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
                                ];
                                $mobileLinks[] = [
                                    'label' => 'Backup Data',
                                    'route' => route('admin.backup.index'),
                                    'active' => request()->routeIs('admin.backup.*'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" />',
                                ];
                            } else {
                                $mobileLinks[] = [
                                    'label' => 'Papan Peringkat',
                                    'route' => route('leaderboard'),
                                    'active' => request()->routeIs('leaderboard'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />',
                                ];
                                $mobileLinks[] = [
                                    'label' => 'Histori Kuis Saya',
                                    'route' => route('quiz.history'),
                                    'active' => request()->routeIs('quiz.history'),
                                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />',
                                ];
                            }
                        @endphp

                        @foreach($mobileLinks as $item)
                            <a href="{{ $item['route'] }}"
                               @click="open = false"
                               class="flex items-center justify-between px-3.5 py-3 rounded-2xl border transition-all {{ $item['active'] ? 'bg-gradient-to-r from-fuchsia-600/25 via-indigo-600/20 to-cyan-500/10 border-fuchsia-400/40 text-white shadow-[0_0_20px_rgba(217,70,239,0.18)]' : 'bg-white/[0.03] border-white/5 text-gray-300 hover:bg-white/10 hover:text-white' }}">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl flex items-center justify-center {{ $item['active'] ? 'bg-fuchsia-500 text-white shadow-md shadow-fuchsia-500/30' : 'bg-white/5 text-gray-400' }}">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $item['icon'] !!}</svg>
                                    </div>
                                    <span class="font-bold text-sm">{{ $item['label'] }}</span>
                                </div>
                                @if($item['active'])
                                    <span class="w-2 h-2 rounded-full bg-fuchsia-400 shadow-[0_0_8px_rgba(232,121,249,0.9)]"></span>
                                @else
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                    @else
                    <div class="space-y-3 pt-4">
                        <a href="{{ route('login') }}" class="flex items-center justify-center w-full py-3 rounded-2xl bg-white/10 border border-white/15 text-white font-bold text-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="flex items-center justify-center w-full py-3 rounded-2xl bg-gradient-to-r from-fuchsia-600 to-blue-600 text-white font-bold text-sm shadow-lg">Daftar Sekarang</a>
                    </div>
                    @endauth
                </div>

                @auth
                <!-- Drawer Footer Actions -->
                <div class="p-5 pt-3 border-t border-white/10 space-y-2 bg-black/20">
                    <a href="{{ route('profile.edit') }}"
                       @click="open = false"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-gray-200 font-semibold text-sm transition-all">
                        <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        <span>{{ __('Profil Saya') }}</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/25 text-rose-300 font-bold text-sm transition-all">
                            <svg class="w-5 h-5 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            <span>{{ __('Keluar') }}</span>
                        </button>
                    </form>
                </div>
                @endauth
            </aside>
        </div>
    </template>
</nav>
