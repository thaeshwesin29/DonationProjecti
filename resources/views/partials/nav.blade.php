<!-- Add Google Font for Myanmar -->
@if(app()->getLocale() === 'mm')
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Myanmar&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Noto Sans Myanmar', sans-serif;
        }
    </style>
@endif

<nav x-data="{ isOpen: false }" class="bg-white shadow-sm fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16">

        <!-- Logo -->
        <a href="/" class="flex items-center space-x-2 no-underline">
            <img src="{{ asset('images/givemm.png') }}" alt="Logo" class="h-10 w-10">
            <span class="text-xl font-bold text-teal-600
                {{ app()->getLocale() === 'mm' ? 'text-lg tracking-wide leading-snug' : '' }}">
                {{ __('messages.name') }}
            </span>
        </a>

        <!-- Desktop Menu -->

        <div class="hidden md:flex items-center space-x-6">
            <a href="{{ route('personalCampagins') }}" class="text-gray-700 hover:text-teal-600 no-underline">Campaigns</a>
            <a href="{{ route('fundraiser.hero') }}" class="text-gray-700 hover:text-teal-600 no-underline">Fundraiser</a>
            <a href="#about" class="text-gray-700 hover:text-teal-600 no-underline">About Us</a>
            <a href="#contact" class="text-gray-700 hover:text-teal-600 no-underline">Contact</a>

        <div class="hidden md:flex flex-wrap items-center gap-x-6 gap-y-2 {{ app()->getLocale() === 'mm' ? 'text-base' : '' }}">
            <a href="{{ route('personalCampagins') }}" class="text-gray-700 hover:text-teal-600 no-underline">{{ __('messages.campaigns') }}</a>
            <a href="#fundraiser" class="text-gray-700 hover:text-teal-600 no-underline">{{ __('messages.fundraiser') ?? 'Fundraiser' }}</a>
            <a href="#about" class="text-gray-700 hover:text-teal-600 no-underline">{{ __('messages.about') ?? 'About Us' }}</a>
            <a href="#contact" class="text-gray-700 hover:text-teal-600 no-underline">{{ __('messages.contact') ?? 'Contact' }}</a>

            <!-- Language Switch -->
            <form action="{{ route('language.change.post') }}" method="POST" style="display: inline;">
                @csrf
                <select name="locale" onchange="this.form.submit()"
                    class="text-sm border border-gray-300 rounded-md px-2 py-1">
                    <option value="en" {{ app()->getLocale() === 'en' ? 'selected' : '' }}>English</option>
                    <option value="mm" {{ app()->getLocale() === 'mm' ? 'selected' : '' }}>Myanmar</option>
                </select>
            </form>


            <!-- Search -->
            <form action="/search" method="GET" class="relative">
                <input type="search" name="q" placeholder="{{ __('messages.search') ?? 'Search...' }}"
                    class="w-48 pl-9 pr-3 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" />
                <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500">🔍</button>
            </form>
        </div>

        <!-- Auth & Hamburger -->
        <div class="flex items-center space-x-4">
            @guest

                <a href="{{ route('login') }}" class="text-gray-600 hover:text-teal-600 no-underline">Login</a>
                <a href="{{ route('register') }}" class="text-gray-600 hover:text-teal-600 no-underline">Register</a>

                <a href="{{ route('login') }}" class="text-gray-600 hover:text-teal-600 no-underline">{{ __('messages.login') }}</a>
                <a href="{{ route('register') }}" class="text-gray-600 hover:text-teal-600 no-underline">{{ __('messages.register') }}</a>

            @endguest

            @auth
                <span class="text-teal-600 font-semibold">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-teal-600">{{ __('Logout') }}</button>
                </form>
            @endauth

            <!-- Mobile Toggle -->
            <button @click="isOpen = !isOpen" class="md:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!isOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="isOpen" @click.away="isOpen = false"
        class="md:hidden px-4 pb-4 space-y-3 bg-white shadow transition-all duration-300">
        <a href="{{ route('personalCampagins') }}" class="block text-gray-700 hover:text-teal-600">{{ __('messages.campaigns') }}</a>
        <a href="#fundraiser" class="block text-gray-700 hover:text-teal-600">{{ __('messages.fundraiser') ?? 'Fundraiser' }}</a>
        <a href="#about" class="block text-gray-700 hover:text-teal-600">{{ __('messages.about') ?? 'About Us' }}</a>
        <a href="#contact" class="block text-gray-700 hover:text-teal-600">{{ __('messages.contact') ?? 'Contact' }}</a>
        <form action="/search" method="GET" class="relative">
            <input type="search" name="q" placeholder="{{ __('messages.search') ?? 'Search...' }}"
                class="w-full pl-9 pr-3 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-teal-500 focus:border-teal-500" />
            <button type="submit" class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500">🔍</button>
        </form>
    </div>
</nav>
