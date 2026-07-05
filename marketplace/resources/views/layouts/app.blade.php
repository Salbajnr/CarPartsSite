<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CarParts.ie') — Ireland\'s Car Parts Marketplace</title>
    <meta name="description" content="@yield('description', 'Buy and sell quality car parts across Ireland. New and used parts from private sellers and professional dealers.')">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    @livewireStyles
    <style>
        [x-cloak] { display: none !important; }
        .line-clamp-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .scrollbar-thin::-webkit-scrollbar { width: 4px; }
        .scrollbar-thin::-webkit-scrollbar-track { background: #f1f5f9; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    </style>
    @stack('head')
</head>
<body class="bg-gray-50 font-sans antialiased text-gray-900 min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false, searchOpen: false }">

{{-- ============================================================ HEADER ============================================================ --}}
<header class="sticky top-0 z-50 bg-white border-b border-gray-200 shadow-sm" x-data="{ scrolled: false }" @scroll.window="scrolled = window.scrollY > 10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-3 h-14">
            {{-- Logo --}}
            <a href="/" class="flex items-center gap-2 flex-shrink-0">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                </div>
                <span class="font-bold text-gray-900 text-lg hidden sm:block">CarParts<span class="text-blue-600">.ie</span></span>
            </a>

            {{-- Desktop Search --}}
            <form action="{{ route('listings.index') }}" method="GET" class="hidden md:flex flex-1 max-w-xl items-center bg-gray-100 rounded-lg px-3 h-9 gap-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:bg-white transition-all">
                <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search car parts, e.g. BMW E90 headlight..." class="flex-1 bg-transparent text-sm outline-none placeholder-gray-400">
            </form>

            {{-- Nav links (desktop) --}}
            <nav class="hidden lg:flex items-center gap-1 ml-2">
                <a href="{{ route('listings.index') }}" class="px-3 py-1.5 text-sm font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors">Browse Parts</a>
                <a href="{{ route('dealers.index') }}" class="px-3 py-1.5 text-sm font-medium text-gray-600 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors">Dealers</a>
            </nav>

            {{-- Spacer --}}
            <div class="flex-1 lg:flex-none"></div>

            {{-- Mobile search toggle --}}
            <button @click="searchOpen = !searchOpen" class="md:hidden p-2 text-gray-500 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </button>

            {{-- Place Ad CTA --}}
            @auth
            <a href="{{ route('sell.index') }}" class="flex-shrink-0 inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="hidden sm:block">Place Ad</span>
            </a>
            @else
            <a href="{{ route('sell.index') }}" class="flex-shrink-0 inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span class="hidden sm:block">Place Ad</span>
            </a>
            @endauth

            {{-- Auth section --}}
            @auth
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center gap-2 text-sm text-gray-700 hover:text-gray-900">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center text-blue-700 font-semibold text-xs">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <svg class="w-4 h-4 text-gray-400 hidden sm:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" @click.outside="open = false" x-cloak
                     class="absolute right-0 mt-1 w-52 bg-white border border-gray-200 rounded-xl shadow-lg py-1 z-50">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="font-semibold text-gray-900 text-sm truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                    <a href="{{ route('account.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        My Account
                    </a>
                    <a href="{{ route('account.index') }}?tab=ads" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        My Ads
                    </a>
                    <a href="{{ route('account.index') }}?tab=saved" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        Saved
                    </a>
                    <a href="{{ route('account.index') }}?tab=messages" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        Messages
                    </a>
                    <div class="border-t border-gray-100 mt-1">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <div class="hidden sm:flex items-center gap-2">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 px-3 py-1.5 rounded-md hover:bg-gray-100 transition-colors">Log in</a>
                <a href="{{ route('register') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 px-3 py-1.5 rounded-md hover:bg-blue-50 transition-colors">Register</a>
            </div>
            @endauth
        </div>

        {{-- Mobile search bar --}}
        <div x-show="searchOpen" x-cloak class="pb-3 md:hidden">
            <form action="{{ route('listings.index') }}" method="GET" class="flex items-center bg-gray-100 rounded-lg px-3 h-9 gap-2 focus-within:ring-2 focus-within:ring-blue-500 focus-within:bg-white transition-all">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search car parts..." class="flex-1 bg-transparent text-sm outline-none placeholder-gray-400" autofocus>
            </form>
        </div>
    </div>
</header>

{{-- Toast notifications --}}
<x-toast />

{{-- ============================================================ MAIN CONTENT ============================================================ --}}
<main class="flex-1">
    @yield('content')
</main>

{{-- ============================================================ FOOTER ============================================================ --}}
<footer class="bg-gray-900 text-gray-400 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                        </svg>
                    </div>
                    <span class="font-bold text-white text-lg">CarParts<span class="text-blue-400">.ie</span></span>
                </div>
                <p class="text-sm leading-relaxed">Ireland's largest marketplace for new and used car parts. Connecting buyers with private sellers and professional dealers nationwide.</p>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm">Browse</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('listings.index') }}" class="hover:text-white transition-colors">All Parts</a></li>
                    <li><a href="{{ route('listings.index') }}?condition=new" class="hover:text-white transition-colors">New Parts</a></li>
                    <li><a href="{{ route('listings.index') }}?is_featured=1" class="hover:text-white transition-colors">Featured Ads</a></li>
                    <li><a href="{{ route('dealers.index') }}" class="hover:text-white transition-colors">Find a Dealer</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm">Sell</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('sell.index') }}" class="hover:text-white transition-colors">Place an Ad</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white transition-colors">Create Account</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition-colors">Log In</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-semibold text-white mb-3 text-sm">Help</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white transition-colors">How it Works</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Safety Tips</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-gray-800 mt-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <p>© {{ date('Y') }} CarParts.ie — All rights reserved.</p>
            <p>Made with ❤️ in Ireland</p>
        </div>
    </div>
</footer>

{{-- Mobile bottom nav --}}
<nav class="sm:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 z-40">
    <div class="grid grid-cols-5 h-14">
        <a href="/" class="flex flex-col items-center justify-center gap-0.5 text-gray-500 hover:text-blue-600 {{ request()->is('/') ? 'text-blue-600' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
            <span class="text-xs font-medium">Home</span>
        </a>
        <a href="{{ route('listings.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-gray-500 hover:text-blue-600 {{ request()->is('car-parts*') ? 'text-blue-600' : '' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <span class="text-xs font-medium">Search</span>
        </a>
        <a href="{{ route('sell.index') }}" class="flex flex-col items-center justify-center">
            <div class="w-10 h-10 bg-blue-600 rounded-full flex items-center justify-center -mt-4 shadow-lg">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            </div>
            <span class="text-xs font-medium text-blue-600 mt-0.5">Sell</span>
        </a>
        @auth
        <a href="{{ route('account.index') }}?tab=messages" class="flex flex-col items-center justify-center gap-0.5 text-gray-500 hover:text-blue-600 relative">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="text-xs font-medium">Messages</span>
        </a>
        <a href="{{ route('account.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-gray-500 hover:text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="text-xs font-medium">Account</span>
        </a>
        @else
        <a href="{{ route('account.index') }}?tab=messages" class="flex flex-col items-center justify-center gap-0.5 text-gray-500">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
            <span class="text-xs font-medium">Messages</span>
        </a>
        <a href="{{ route('login') }}" class="flex flex-col items-center justify-center gap-0.5 text-gray-500 hover:text-blue-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            <span class="text-xs font-medium">Login</span>
        </a>
        @endauth
    </div>
</nav>

<div class="h-14 sm:hidden"></div>{{-- Spacer for bottom nav --}}

@livewireScripts
@stack('scripts')
</body>
</html>
