<!-- resources/views/partials/nav.blade.php -->
<nav x-data="{ isOpen: false, authModalOpen: false, activeForm: 'login' }" class="bg-white shadow-sm fixed w-full z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-16 [a]:no-underline">
        <a href="/" class="flex items-center no-underline">
            <img src="{{ asset('images/givemm.png') }}" alt="Logo" class="h-10 w-10">
            <span class="ml-2 text-xl font-bold text-teal-600">Golden Kindness</span>
        </a>

        <div class="hidden md:flex items-center space-x-8">
            <a href="#campaigns" class="text-gray-600 hover:text-teal-600 no-underline">Campaigns</a>
            <a href="#fundraiser" class="text-gray-600 hover:text-teal-600 no-underline">Fundraiser</a>
            <a href="#about" class="text-gray-600 hover:text-teal-600 no-underline">About Us</a>
            <a href="#contact" class="text-gray-600 hover:text-teal-600 no-underline">Contact</a>

            <!-- Search Bar -->
            <form action="/search" method="GET" class="relative">
                <input type="search" name="q" placeholder="Search..."
                    class="block w-40 md:w-56 p-2 ps-9 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-teal-500 focus:border-teal-500 transition"
                    required />
                <button type="submit"
                    class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-500 hover:text-teal-600">
                    {{-- <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 20 20"> --}}
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- Auth Links -->
        <div class="flex items-center space-x-4">
            @guest
                <a href="{{ route('login') }}" class="text-gray-600 hover:text-teal-600 no-underline">Login</a>
                <a href="{{ route('register') }}" class="text-gray-600 hover:text-teal-600 no-underline">Register</a>
            @endguest

            @auth
                <span class="text-teal-600 font-semibold hover:text-teal-700">
                    {{ Auth::user()->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-600 hover:text-teal-600">Logout</button>
                </form>
            @endauth
        </div>
    </div>
</nav>
