<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register | GiveMM</title>
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }

        .register-bg {
            background: #6e8efb;
            background: linear-gradient(135deg, #6e8efb 0%, #a777e3 100%);
        }
    </style>
</head>

<body class="register-bg min-h-screen flex items-center justify-center">

    <div class="w-full max-w-5xl flex flex-col md:flex-row rounded-2xl shadow-xl overflow-hidden my-10 bg-transparent">
        <!-- Left Side -->
        <aside class="hidden md:flex flex-col justify-center items-center w-1/2 p-10 bg-transparent">
            <h1 class="text-5xl font-bold text-white mb-4">GiveMM</h1>
            <p class="text-xl text-white italic">( kindness is always fashionable )</p>
        </aside>

        <!-- Right Side / Registration Card -->
        <section class="bg-white w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center rounded-2xl">
            <header class="flex flex-col items-center mb-6">
                <a href="/" class="flex items-center mb-2">
                    <img src="{{ asset('images/givemm.png') }}" alt="GiveMM Logo" class="w-12 h-12" />
                </a>
                <h2 class="text-xl font-semibold text-gray-800">Register</h2>
                <p class="text-gray-500 text-sm italic mt-1">If you want happiness for a lifetime, help someone else.
                </p>
            </header>

            <form method="POST" action="{{ route('register') }}" class="space-y-6" novalidate>
                @csrf

                <div class="flex gap-4">
                    <div class="flex-1">
                        <x-input-label for="name" />
                        <x-text-input id="name" name="name" type="text" :value="old('name')" autocomplete="name"
                            autofocus placeholder="Your full name"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-black-500 @enderror" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="flex-1">
                        <x-input-label for="email" />
                        <x-text-input id="email" name="email" type="email" :value="old('email')"
                            autocomplete="email" placeholder="you@example.com"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-black-500 @enderror" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>
                </div>

                <div>
                    <x-input-label for="password" />
                    <x-text-input id="password" name="password" type="password" autocomplete="new-password"
                        placeholder="Enter password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-black-500 @enderror" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="password_confirmation" />
                    <x-text-input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password" placeholder="Confirm password"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password_confirmation') border-black-500 @enderror" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <div class="flex items-center">
                    <input id="terms" name="terms" type="checkbox" class="mr-2" />
                    <label for="terms" class="text-sm text-gray-600">
                        I agree with the <a href="#" class="underline hover:text-teal-600">terms and
                            conditions</a>
                    </label>
                </div>
                @error('terms')
                    <p class="ml-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <x-primary-button class="w-full py-3 rounded-lg font-semibold hover:bg-gray-900 transition">
                    {{ __('Register') }}
                </x-primary-button>
            </form>


            <p class="mt-6 text-center text-sm text-gray-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:underline">Login</a>
            </p>
        </section>
    </div>

</body>

</html>
