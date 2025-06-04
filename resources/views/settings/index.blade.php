@extends('layouts.admin') <!-- or your correct layout file -->

@section('content')
<div class="max-w-3xl mx-auto p-6 bg-white dark:bg-slate-800 shadow-md rounded-lg mt-10 text-gray-800 dark:text-gray-100">
    <h2 class="text-2xl font-bold mb-6">{{ __('messages.settings') }}</h2>

    <!-- Language Selection -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{ __('messages.settings') }}</h3>
        <form action="{{ route('locale.change') }}" method="POST" class="space-y-2">
            @csrf
            <select name="locale" onchange="this.form.submit()" class="w-full p-2 border rounded bg-white dark:bg-slate-700 text-black dark:text-white">
                <option value="en" {{ session('locale') == 'en' ? 'selected' : '' }}>English</option>
                <option value="mm" {{ session('locale') == 'mm' ? 'selected' : '' }}>မြန်မာ</option>
            </select>
        </form>
    </div>

   <!-- Theme Toggle -->
    <div class="mb-6">
        <h3 class="text-lg font-semibold mb-2">{{ __('messages.theme_mode') }}</h3>
        <div class="flex items-center space-x-4">
            <label for="themeToggle" class="inline-flex relative items-center cursor-pointer">
                <input type="checkbox" id="themeToggle" class="sr-only peer">
                <div class="w-11 h-6 bg-gray-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-500 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:bg-blue-600"></div>
                <div class="absolute left-1 top-1 w-4 h-4 bg-white rounded-full transition-transform peer-checked:translate-x-full"></div>
                <span class="ml-3 text-sm font-medium text-gray-900 dark:text-gray-300" id="themeLabel">
                    {{ __('messages.light_mode') }}
                </span>
            </label>
        </div>
    </div>


    <!-- Placeholder for other future settings -->
    <div class="mt-8">
        <h3 class="text-lg font-semibold mb-2">Other Settings</h3>
        <p class="text-sm text-gray-500 dark:text-gray-400">More settings can be added here later...</p>
    </div>
</div>

<!-- Theme Script -->
<script>
    function setTheme(mode) {
        if (mode === 'dark') {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }

    // Apply stored theme on load
    document.addEventListener('DOMContentLoaded', () => {
        const storedTheme = localStorage.getItem('theme');
        if (storedTheme === 'dark') {
            document.documentElement.classList.add('dark');
        }
    });
</script>
@endsection
