@php
    $typeId = Str::contains(Route::currentRouteName(), 'charity-campaigns') ? 9 : 8;
@endphp
<x-campaign-form-layout title="Support a Cause<br />Make a Difference"
    description="Choose a charity and start a campaign that creates impact." :backHref="route('user.start')">
    <form method="POST" action="{{ route('user.charity-campaigns.store') }}" enctype="multipart/form-data"
        class="space-y-6">
        @csrf

        <x-form-header title="Start a Charity Fundraiser" subtitle="Start making a difference today" />

        {{-- Hidden Fields --}}
        <input type="hidden" name="type_id" value="{{ $typeId }}">
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        <x-input-label for="title" :value="__('Campaign Title')" />
        <x-text-input id="title" name="title" type="text" required class="w-full" />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />

        <x-input-label for="category_id" :value="__('Category')" />
        <x-select id="category_id" name="category_id" :options="$categoryDropdown" :selected="old('category_id')" label="Category" required />
        <x-input-error :messages="$errors->get('category_id')" class="mt-1" />

        <x-input-label for="charity_id" :value="__('Charity Name')" />
        <x-select id="charity_id" name="charity_id" :options="$charityDropdown" :selected="old('charity')" label="Charity Name" required />
        <x-input-error :messages="$errors->get('charity')" class="mt-1" />

        <x-input-label for="amount" :value="__('Target Amount')" />
        <x-text-input id="amount" name="amount" type="number" min="0" required class="w-full"
            placeholder="500000 MMK" />
        <x-input-error :messages="$errors->get('amount')" class="mt-1" />

        {{-- <x-input-label for="end_date" :value="__('Campaign End Date')" />
        <x-text-input id="end_date" name="end_date" type="date" required class="w-full" />
        <x-input-error :messages="$errors->get('end_date')" class="mt-1" /> --}}

        <x-input-label for="image" :value="__('Upload Image')" />
        <x-file-upload label="Upload Image" id="image" name="image" accept="image/*" required />
        <x-input-error :messages="$errors->get('image')" class="mt-1" />

        <x-input-label for="video" :value="__('Upload Video')" />
        <x-file-upload label="Upload Video" id="video" name="video" accept="video/*" />
        <x-input-error :messages="$errors->get('video')" class="mt-1" />

        <x-input-label for="story" :value="__('Campaign Story')" />
        <x-textarea id="story" name="story" rows="4" required placeholder="Describe your mission..."
            class="w-full" />
        <x-input-error :messages="$errors->get('story')" class="mt-1" />

        <x-checkbox name="terms"
            label='I agree to the <a href="#" class="text-indigo-600 underline">terms and conditions</a>' required />

        <x-primary-button class="w-full justify-center py-3 text-lg">
            Create New Campaign 🚀
        </x-primary-button>
    </form>
</x-campaign-form-layout>
