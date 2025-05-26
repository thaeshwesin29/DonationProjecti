<div class="flex flex-col md:flex-row">
    <!-- Modern Sidebar Navigation -->
    <aside class="w-full md:w-64 bg-white border-r border-gray-100 px-6 py-8">
        <nav class="space-y-2">
            <a href="{{ route('profiles.index') }}"
                class="flex items-center px-4 py-3 rounded-xl text-gray-700 hover:bg-purple-50 transition-all duration-300 group no-underline">
                <div
                    class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <i class="fas fa-home text-purple-600 text-sm"></i>
                </div>
                <span class="ml-3 font-medium">Overview</span>
            </a>

            <a href="{{ route('profiles.edit', ['userId' => Auth::id()]) }}"
                class="flex items-center px-4 py-3 rounded-xl text-gray-700 hover:bg-purple-50 transition-all duration-300 group no-underline">
                <div
                    class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <i class="fas fa-cog text-purple-600 text-sm"></i>
                </div>
                <span class="ml-3 font-medium">Settings</span>
            </a>

            <a href="#"
                class="flex items-center px-4 py-3 rounded-xl text-gray-700 hover:bg-purple-50 transition-all duration-300 group no-underline">
                <div
                    class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <i class="fas fa-bullhorn text-purple-600 text-sm"></i>
                </div>
                <span class="ml-3 font-medium">Campaigns</span>
            </a>

            <a href="#"
                class="flex items-center px-4 py-3 rounded-xl text-gray-700 hover:bg-purple-50 transition-all duration-300 group no-underline">
                <div
                    class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                    <i class="fas fa-hand-holding-heart text-purple-600 text-sm"></i>
                </div>
                <span class="ml-3 font-medium">Donations</span>
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-8">
            @csrf
            <button type="submit"
                class="w-full flex items-center px-4 py-2.5 rounded-xl text-red-600 hover:bg-red-50 transition-colors duration-300">
                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-sign-out-alt text-sm"></i>
                </div>
                <span class="ml-3 font-medium">Logout</span>
            </button>
        </form>
    </aside>



{{-- </div>
</div>
</div>
<style>
    @keyframes floating {
        0% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-10px);
        }

        100% {
            transform: translateY(0px);
        }
    }

    .floating-effect {
        animation: floating 3s ease-in-out infinite;
    }
</style> --}}
