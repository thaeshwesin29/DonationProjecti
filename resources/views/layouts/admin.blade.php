
<!DOCTYPE html>
<html lang="en">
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
