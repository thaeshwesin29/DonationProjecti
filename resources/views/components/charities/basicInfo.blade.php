<!-- Step 1 -->
            <div x-show="currentStep === 1" x-transition class="space-y-6" x-data="{ selectedLegalStructure: null }">
                <x-input-label for="charityName" value="Charity Name" required />
                <x-text-input id="charityName" name="charityName" type="text" value="{{ old('charityName') }}"
                    placeholder="Enter charity name" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('charityName')" class="text-sm text-red-500" />

                <x-input-label for="charitablePurpose" value="Charitable Purpose(s)" required />
                <x-textarea id="charitablePurpose" name="charitablePurpose" rows="4"
                    placeholder="Describe the charity's purpose and public benefit"
                    value="{{ old('charitablePurpose') }}" />
                <x-input-error :messages="$errors->get('charitablePurpose')" class="text-sm text-red-500" />

                <x-input-label for="contactEmail" value="Contact Email" required />
                <x-text-input id="contactEmail" name="contactEmail" type="email" value="{{ old('contactEmail') }}"
                    placeholder="contact@example.com" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('contactEmail')" class="text-sm text-red-500" />

                <x-input-label for="dateOfEstablishment" value="Date of Establishment" required />
                <x-text-input id="dateOfEstablishment" name="dateOfEstablishment" type="date"
                    value="{{ old('dateOfEstablishment') }}"
                    class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('dateOfEstablishment')" class="text-sm text-red-500" />
            </div>
