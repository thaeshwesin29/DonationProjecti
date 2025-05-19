<!-- Step 1 -->
<div x-show="currentStep === 1" x-transition class="space-y-6" x-data="{ selectedLegalStructure: null }">
    <!-- Charity Name -->
    <x-input-label for="name" :value="__('messages.charity_name')" required />
    <x-text-input id="name" name="name" type="text" value="{{ old('name') }}" :placeholder="__('messages.charity_name_placeholder')"
        class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('name')" class="text-sm text-red-500" />

    <!-- Charitable Purpose -->
    <x-input-label for="charitablePurpose" :value="__('messages.charitable_purpose')" required />
    <x-textarea id="charitablePurpose" name="charitablePurpose" rows="4" :placeholder="__('messages.charitable_purpose_placeholder')"
        value="{{ old('charitablePurpose') }}" />
    <x-input-error :messages="$errors->get('charitablePurpose')" class="text-sm text-red-500" />

    <!-- Contact Email -->
    <x-input-label for="contactEmail" :value="__('messages.contact_email')" required />
    <x-text-input id="contactEmail" name="contactEmail" type="email" value="{{ old('contactEmail') }}"
        :placeholder="__('messages.contact_email_placeholder')" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('contactEmail')" class="text-sm text-red-500" />

    <!-- Contact Phone no -->
    <x-input-label for="contactPhone" :value="__('messages.phone')" />
    <div class="flex">
        <span
            class="inline-flex items-center px-3 rounded-l-xl border border-r-0 border-gray-300 bg-gray-100 text-gray-600 text-sm select-none">+959</span>
        <x-text-input id="company_phone" name="company_phone" type="tel" maxlength="9" minlength="9"
            value="{{ old('company_phone') ? ltrim(old('company_phone'), '+959') : '' }}" :placeholder="__('messages.phone_placeholder')"
            class="w-full rounded-r-xl border-gray-300 focus:ring-teal-500" pattern="\d{9}" inputmode="numeric" />
    </div>
    <x-input-error :messages="$errors->get('contactPhone')" class="text-sm text-red-500" />

    <!-- Date of Establishment -->
    {{-- <x-input-label for="dateOfEstablishment" :value="__('messages.date_of_establishment')" required />
    <x-text-input id="dateOfEstablishment" name="dateOfEstablishment" type="date"
        value="{{ old('dateOfEstablishment') }}" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
    <x-input-error :messages="$errors->get('dateOfEstablishment')" class="text-sm text-red-500" /> --}}
</div>
