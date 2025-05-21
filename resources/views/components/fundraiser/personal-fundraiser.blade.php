@php
    $typeId = Str::contains(Route::currentRouteName(), 'personal-campaigns') ? 8 : 9;
@endphp
<x-campaign-form-layout title="Launch Your Mission<br />Change the World"
    description="Tell your story, connect with people, and start your fundraising journey." :backHref="route('user.start')">
    <form method="POST" action="{{ route('user.personal-campaigns.store') }}" enctype="multipart/form-data"
        class="space-y-6">
        @csrf

        <x-form-header title="New Personal Campaign" subtitle="Start making a difference today" />

        {{-- Hidden Fields --}}
        <input type="hidden" name="type_id" value="{{ $typeId }}">
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">
        {{-- <input type="hidden" name="status_id" value="1">
        <input type="hidden" name="current_amount" value="0"> --}}

        <x-input-label for="title" :value="__('Campaign Title')" />
        <x-text-input id="title" name="title" type="text" class="w-full" placeholder="Amazing Project 2024" />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />

        <x-input-label for="category_id" :value="__('Category')" />
        <x-select id="category_id" name="category_id" :options="$categoryDropdown" :selected="old('category_id')" label="Category" />
        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />

        <x-input-label for="goal_amount" :value="__('Target Amount')" />
        <x-text-input id="goal_amount" name="goal_amount" type="number" class="w-full" placeholder="500000 MMK" />
        <x-input-error :messages="$errors->get('goal_amount')" class="mt-1" />

        {{-- <x-input-label for="end_date" :value="__('Campaign End Date')" />
        <x-text-input id="end_date" name="end_date" type="date" required class="w-full" />
        <x-input-error :messages="$errors->get('end_date')" class="mt-1" /> --}}

        <x-input-label for="image" :value="__('Upload Image')" />
        <x-file-upload label="Upload Image" id="image" name="image" accept="image/*" required />
        <x-input-error :messages="$errors->get('image')" class="mt-1" />

        <x-input-label for="video" :value="__('Upload Video')" />
        <x-file-upload label="Upload Video" id="video" name="video" accept="video/*" />
        <x-input-error :messages="$errors->get('video')" class="mt-1" />

        <x-input-label for="description" :value="__('Campaign Story')" />
        <x-textarea id="description" name="description" rows="4" placeholder="Tell your compelling story..."
            class="w-full" />
        <x-input-error :messages="$errors->get('description')" class="mt-1" />

        <x-checkbox name="terms"
            label='I agree to the <a href="#" class="text-indigo-600 underline">terms and conditions</a>' required />


        <x-primary-button class="w-full justify-center py-3 text-lg">
            Create New Campaign 🚀
        </x-primary-button>
    </form>
</x-campaign-form-layout>
