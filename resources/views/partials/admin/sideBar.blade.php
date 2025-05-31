
<aside class="w-64 bg-slate-800 text-white p-6 flex flex-col space-y-6">
    <h1 class="text-2xl font-bold mb-4">Give<span class="text-teal-400">MM</span></h1>

    <nav class="flex flex-col space-y-2 text-sm text-white [&>a]:no-underline [&>a]:text-white">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->routeIs('dashboard') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 9.75L12 4l9 5.75M4.5 10.5V19a1.5 1.5 0 001.5 1.5h3A1.5 1.5 0 0010.5 19v-3.75A1.5 1.5 0 0112 13.5a1.5 1.5 0 011.5 1.5V19a1.5 1.5 0 001.5 1.5h3a1.5 1.5 0 001.5-1.5v-8.5" />
            </svg>
            <span>Dashboard</span>
        </a>

        <!-- Users -->
        <a href="{{ url('/users') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('users*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17.25 6.75A4.5 4.5 0 1112 2.25a4.5 4.5 0 015.25 4.5zM6 21v-2.25A4.5 4.5 0 0110.5 14.25h3A4.5 4.5 0 0118 18.75V21" />
            </svg>
            <span>Users</span>
        </a>

        <!-- Categories -->
        <a href="{{ url('/categories') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('categories*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            <span>Categories</span>
        </a>

        <!-- Campaigns -->
        <a href="{{ url('/campaigns') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('campaigns*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 6.75L12 12l9-5.25M3 17.25l9-5.25 9 5.25" />
            </svg>
            <span>Campaigns</span>
        </a>

        <!-- Charities -->
        <a href="{{ url('/charities') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('charities*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 3v1.5M12 19.5V21M4.219 4.219l1.061 1.061M18.719 18.719l1.061 1.061M3 12h1.5M19.5 12H21M4.219 19.781l1.061-1.061M18.719 5.281l1.061-1.061M12 6a6 6 0 000 12 6 6 0 000-12z" />
            </svg>
            <span>Charities</span>
        </a>

        <!-- Donations -->
        <a href="{{ url('/donations') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('donations*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 8c-1.657 0-3 1.567-3 3.5S10.343 15 12 15s3-1.567 3-3.5S13.657 8 12 8zM3 12a9 9 0 1118 0 9 9 0 01-18 0z" />
            </svg>
            <span>Donations</span>
        </a>

        <!-- Transactions -->
        <a href="{{ url('/transactions') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('transactions*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 9V7a4 4 0 00-8 0v2m-2 0h12l-1.5 9h-9L7 9zM9 21h6" />
            </svg>
            <span>Transactions</span>
        </a>

        <!-- About -->
        <a href="{{ url('/about') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('about*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 17v-2a2 2 0 012-2h2a2 2 0 012 2v2m1 4H8a1 1 0 01-1-1v-4a4 4 0 014-4h2a4 4 0 014 4v4a1 1 0 01-1 1z" />
            </svg>
            <span>About us</span>
        </a>

        <!-- Settings -->
        <a href="{{ url('/settings') }}"
           class="flex items-center space-x-2 py-2 px-4 rounded {{ request()->is('settings*') ? 'bg-slate-700' : 'hover:bg-slate-700' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M12 6v6l3 3M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span>Settings</span>
        </a>

        <!-- Logout -->
        @auth
        <form method="POST" action="{{ route('logout') }}" class="pt-4">
            @csrf
            <button type="submit"
                    class="flex items-center gap-3 w-full py-2 px-3 rounded-lg hover:bg-red-100 text-red-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-3A2.25 2.25 0 008.25 5.25V9M4.5 12h15m-3.75 4.5V18a2.25 2.25 0 01-2.25 2.25h-3A2.25 2.25 0 016.75 18v-1.5" />
                </svg>
                Logout
            </button>
        </form>
        @endauth
    </nav>
</aside>
