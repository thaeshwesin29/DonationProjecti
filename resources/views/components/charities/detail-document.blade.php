<!-- Step 2 -->
<div x-show="currentStep === 2" x-transition class="space-y-6">
    <!-- Website URL -->
    <x-input-label for="websiteURL" :value="__('messages.website_url')" />
    <x-text-input id="websiteURL" name="websiteURL" type="url" value="{{ old('websiteURL') }}" :placeholder="__('messages.website_url_placeholder')"
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('websiteURL')" class="text-sm text-red-500" />

    <!-- Address -->
    <x-input-label for="address" :value="__('messages.charity_address')" />
    <x-textarea id="address" name="address" rows="3" :placeholder="__('messages.charity_address_placeholder')" />
    <x-input-error :messages="$errors->get('address')" class="text-sm text-red-500" />

    <!-- Governing Document -->
    <x-input-label for="governingDocument" :value="__('messages.governing_document')" required />
    <input type="file" id="governingDocument" name="governingDocument" accept=".pdf"
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('governingDocument')" class="text-sm text-red-500" />

    <!-- Charity Image Gallery -->
    <x-input-label for="images" :value="__('messages.upload_charity_images')" />
    <input type="file" id="images" name="images[]" accept="image/*" multiple
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500" />
    <x-input-error :messages="$errors->get('images')" class="text-sm text-red-500 mt-1" />

    <x-recaptcha />
</div>
