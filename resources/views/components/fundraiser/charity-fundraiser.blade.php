@php
    $typeId = Str::contains(Route::currentRouteName(), 'charity-campaigns') ? 9 : 8;
    $today = now()->format('Y-m-d\TH:i'); // Use 'Y-m-d\TH:i' for datetime-local
@endphp

<x-campaign-form-layout title="Support a Cause<br />Make a Difference"
    description="Choose a charity and start a campaign that creates impact." :backHref="route('user.start')">
    <form method="POST" action="{{ route('charity_campaigns.store') }}" enctype="multipart/form-data"
        class="space-y-6">
        @csrf

        <x-form-header title="Start a Charity Fundraiser" subtitle="Start making a difference today" />

        {{-- Hidden Fields --}}
        <input type="hidden" name="type_id" value="{{ $typeId }}">
        <input type="hidden" name="user_id" value="{{ auth()->id() }}">

        <x-input-label for="title" :value="__('Campaign Title')" />
        <x-text-input id="title" name="title" type="text" required class="w-full" />
        <x-input-error :messages="$errors->get('title')" class="mt-1" />

        {{-- Category and Charity Name in one row --}}
        <div class="flex gap-6">
            <div class="flex-1">
                <x-input-label for="category_id" :value="__('Category')" />
                <x-select id="category_id" name="category_id" :options="$categoryDropdown" :selected="old('category_id')" label="Category" required />
                <x-input-error :messages="$errors->get('category_id')" class="mt-1" />
            </div>
            <div class="flex-1">
                <x-input-label for="charity_id" :value="__('Charity Name')" />
                <x-select id="charity_id" name="charity_id" :options="$charityDropdown" :selected="old('charity')" label="Charity Name" required />
                <x-input-error :messages="$errors->get('charity')" class="mt-1" />
            </div>
        </div>

        {{-- Target Amount full row --}}
        <div>
            <x-input-label for="goal_amount" :value="__('Target Amount')" />
            <x-text-input id="goal_amount" name="goal_amount" type="number" min="0" required class="w-full"
                placeholder="500000 MMK" />
            <x-input-error :messages="$errors->get('goal_amount')" class="mt-1" />
        </div>

        {{-- Start Date & Time and End Date & Time in one row --}}
        <div class="flex gap-6">
            <div class="flex-1">
                <x-input-label for="start_date" :value="__('Start Date & Time')" />
                <x-text-input id="start_date" name="start_date" type="datetime-local" required class="w-full"
                    min="{{ $today }}" value="{{ old('start_date', $today) }}" />
                <x-input-error :messages="$errors->get('start_date')" class="mt-1" />
            </div>
            <div class="flex-1">
                <x-input-label for="end_date" :value="__('End Date & Time')" />
                <x-text-input id="end_date" name="end_date" type="datetime-local" required class="w-full"
                    min="{{ old('start_date', $today) }}" value="{{ old('end_date') }}" />
                <x-input-error :messages="$errors->get('end_date')" class="mt-1" />
            </div>
        </div>

        {{-- Upload Image and Upload Video in one row --}}
        <div class="flex gap-6">
            <div class="flex-1">
                <x-input-label for="image" :value="__('Upload Image')" />
                <x-file-upload label="Upload Image" id="image" name="image[]" accept="image/*" multiple  required />
                <x-input-error :messages="$errors->get('image')" class="mt-1" />
            </div>
            <div class="flex-1">
                <x-input-label for="video" :value="__('Upload Video')" />
                <x-file-upload label="Upload Video" id="video" name="video" accept="video/*" />
                <x-input-error :messages="$errors->get('video')" class="mt-1" />
            </div>
        </div>

        <x-input-label for="description" :value="__('Campaign Story')" />
        <x-textarea id="description" name="description" rows="4" required placeholder="Describe your mission..."
            class="w-full" />
        <x-input-error :messages="$errors->get('description')" class="mt-1" />

        <x-checkbox name="terms"
            label='I agree to the <a href="#" class="text-indigo-600 underline">terms and conditions</a>' required />

        <x-primary-button class="w-full justify-center py-3 text-lg">
            Create New Campaign 🚀
        </x-primary-button>
    </form>
</x-campaign-form-layout>

<script src="{{ asset('js/campaign-form.js') }}"></script>
