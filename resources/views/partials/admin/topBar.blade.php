@php
    $authUser = Auth::user();
@endphp
<!-- Topbar -->
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">
        @if($authUser->hasRole('Admin'))
        Admin Dashboard
        @else
        Editor Dashboard
        @endif

    </h2>

    <div class="flex items-center space-x-4">


        <!-- Notification Icon -->
        <div class="relative" id="notificationToggle">
            <button class="relative focus:outline-none">
                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.5"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 00-5-5.917V4a1 1 0 10-2 0v1.083A6 6 0 006 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="absolute top-0 right-0 inline-block w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            <!-- Notification Dropdown -->
            <div id="notificationMenu" class="absolute right-0 mt-2 w-64 bg-white rounded shadow-lg p-4 text-sm text-gray-700 hidden z-50">
                <p class="font-semibold mb-2">Notifications</p>
                <ul class="space-y-2">
                    <li class="border-b pb-2">New campaign created</li>
                    <li class="border-b pb-2">New charity created</li>
                    <li>No new alerts</li>
                </ul>
            </div>
        </div>




        <!-- Admin Profile with Dropdown -->

        <div class="relative group" id="dropdownToggle">

            <div class="flex items-center space-x-2 bg-white px-3 py-2 rounded shadow cursor-pointer">
                <div class="w-8 h-8 bg-gray-300 rounded-full"></div> <!-- Placeholder avatar -->
                <span class="text-sm font-medium text-gray-700">
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
            </div>

            <!-- Dropdown Menu -->

            <div id="dropdownMenu" class="absolute right-0 mt-2 w-40 bg-white rounded shadow-lg text-sm text-gray-700 hidden z-50">

                <a href="{{ url('/profile') }}" class="block px-4 py-2 hover:bg-gray-100">Profile</a>
                <a href="{{ url('/settings') }}" class="block px-4 py-2 hover:bg-gray-100">Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-600">Logout</button>
                </form>
            </div>
            </div>
        </div>
    </div>

<script>
    const toggle = document.getElementById('dropdownToggle');
    const menu = document.getElementById('dropdownMenu');

    toggle.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    // Optional: hide dropdown if clicking outside
    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            menu.classList.add('hidden');
        }
    });
    const notificationToggle = document.getElementById('notificationToggle');
    const notificationMenu = document.getElementById('notificationMenu');

    notificationToggle.addEventListener('click', (e) => {
        e.stopPropagation();
        notificationMenu.classList.toggle('hidden');
    });

    document.addEventListener('click', (event) => {
        if (!notificationMenu.contains(event.target) && !notificationToggle.contains(event.target)) {
            notificationMenu.classList.add('hidden');
        }
    });
</script>

