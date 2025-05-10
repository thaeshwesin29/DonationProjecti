<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ __('messages.register') }} | GiveMM</title>

    <!-- Fonts and Tailwind CSS -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Inline Styles -->
    <style>
        body {
            font-family: 'Figtree', sans-serif;
        }

        .register-bg {
            background: linear-gradient(135deg, #6e8efb 0%, #a777e3 100%);
        }
    </style>
</head>

<body class="register-bg min-h-screen flex items-center justify-center">

    <!-- Registration Container -->
    <div class="w-full max-w-5xl flex flex-col md:flex-row rounded-2xl shadow-xl overflow-hidden my-10 bg-transparent">

        <!-- Left Side (Logo & Tagline) -->
        <aside class="hidden md:flex flex-col justify-center items-center w-1/2 p-10 bg-transparent">
            <h1 class="text-5xl font-bold text-white mb-4">GiveMM</h1>
            <p class="text-xl text-white italic">{{ __('messages.tagline') }}</p>
        </aside>

        <!-- Right Side (Registration Form) -->
        <section class="bg-white w-full md:w-1/2 p-8 md:p-12 flex flex-col justify-center rounded-2xl">

            <!-- Header Section -->
            <header class="flex flex-col items-center mb-6">
                <a href="/" class="flex items-center mb-2">
                    <img src="{{ asset('images/givemm.png') }}" alt="GiveMM Logo" class="w-12 h-12" />
                </a>
                <h2 class="text-xl font-semibold text-gray-800">{{ __('messages.register') }}</h2>
                <p class="text-gray-500 text-sm italic mt-1">{{ __('messages.registration_quote') }}</p>
            </header>


            <!-- Registration Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-6" novalidate>
                @csrf

                <!-- Full Name and Email -->
                <div class="flex gap-4">
                    <div class="flex-1">
                        <label for="name" class="block text-sm font-medium text-gray-700">{{ __('messages.full_name') }}</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" placeholder="{{ __('messages.full_name') }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="flex-1">
                        <label for="email" class="block text-sm font-medium text-gray-700">{{ __('messages.email') }}</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="{{ __('messages.email') }}"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('email') border-red-500 @enderror" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>
                </div>

                <!-- Password and Confirm Password -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">{{ __('messages.password') }}</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" placeholder="{{ __('messages.password') }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">{{ __('messages.confirm_password') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" placeholder="{{ __('messages.confirm_password') }}"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 text-gray-900 placeholder-gray-400 focus:border-indigo-500 focus:ring-indigo-500 @error('password_confirmation') border-red-500 @enderror" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                </div>

                <!-- Terms and Conditions -->
                <div class="flex items-center">
                    <input id="terms" name="terms" type="checkbox" class="mr-2" />
                    <label for="terms" class="text-sm text-gray-600">
                        {{ __('messages.agree') }} <a href="#" class="underline hover:text-teal-600">{{ __('messages.terms') }}</a>
                    </label>
                </div>
                @error('terms')
                    <p class="ml-2 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 rounded-lg font-semibold bg-indigo-600 text-white hover:bg-gray-900 transition">
                    {{ __('messages.register') }}
                </button>
            </form>

            <!-- Login Link -->
            <p class="mt-6 text-center text-sm text-gray-500">
                {{ __('messages.already_account') }}
                <a href="{{ route('login') }}" class="font-semibold text-teal-600 hover:underline">{{ __('messages.login') }}</a>
            </p>
        </section>
    </div>

</body>

</html>
