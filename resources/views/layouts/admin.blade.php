
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="min-h-screen bg-gray-100 dark:bg-slate-900 text-gray-900 dark:text-gray-100">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @vite('resources/js/app.js')
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    @vite('resources/css/app.css') <!-- Tailwind CSS -->
</head>
<body class="bg-gray-100 font-sans text-gray-900">
    <div class="flex h-screen">
        {{-- sidebar --}}
        @include('partials.admin.sideBar')

        <!-- Main Content -->
        <main class="flex-1 p-6 overflow-auto">

            @yield('content')
        </main>
    </div>
</body>
</html>
