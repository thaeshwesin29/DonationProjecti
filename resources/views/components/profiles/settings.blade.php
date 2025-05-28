<main class="flex-1 px-6 py-8 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto">

        {{-- @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6" role="alert">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif --}}


        <h1 class="text-3xl font-bold text-gray-900 mb-8">Edit Profile Settings</h1>

        <form action="{{ route('profiles.update', ['userId' => Auth::id()]) }}" method="POST"
            enctype="multipart/form-data" class="bg-white rounded-2xl p-8 shadow-[0_4px_24px_rgba(0,0,0,0.05)] space-y-8">
            @csrf
            @method('PUT')

            @php
                $user = Auth::user();
                $existingImage = optional(
                    $user->medias()->whereHas('type', fn($q) => $q->where('name', 'image'))->latest()->first(),
                )->url;
            @endphp
            <x-profile-image-upload :currentImage="$existingImage" />

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-input-label for="name" :value="__('Full Name')" />
                    <x-text-input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                        required autofocus autocomplete="name" placeholder="Enter your full name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                        required autocomplete="email" placeholder="Enter your email address"/>
                    <x-input-error :messages="$errors->get('email')" class="mt-1" />
                </div>

                <div class="relative">
                    <x-input-label for="current_password" :value="__('Current Password')" />
                    <x-text-input id="current_password" name="current_password" type="password"
                        autocomplete="current-password" placeholder="Enter your current password" />
                    <x-password-toggle-button fieldId="current_password" />
                    <x-input-error :messages="$errors->get('current_password')" class="mt-1" />
                </div>

                <div class=" relative">
                    <x-input-label for="password" :value="__('New Password')" />
                    <x-text-input id="password" name="password" type="password"  autocomplete="new-password"
                        placeholder="Enter a new password" value="{{ old('password') }}" class="pr-10" />
                    <x-password-toggle-button fieldId="password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-1" />
                </div>
            </div>

            <div class="text-right">
            <x-primary-button variant="inline">
                <i class="fas fa-save mr-2"></i> Save Changes
            </x-primary-button>
        </div>

        </form>
    </div>
</main>
