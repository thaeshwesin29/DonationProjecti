<!-- Step 2 -->
            <div x-show="currentStep === 2" x-transition class="space-y-6">
                <x-input-label for="websiteURL" value="Website URL" />
                <x-text-input id="websiteURL" name="websiteURL" type="url" value="{{ old('websiteURL') }}"
                    placeholder="https://example.org" class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('websiteURL')" class="text-sm text-red-500" />

                <x-input-label for="address" value="Address" />
                <x-textarea id="address" name="address" rows="3"
                    placeholder="Physical address or headquarters location" />
                <x-input-error :messages="$errors->get('address')" class="text-sm text-red-500" />

                <x-input-label for="governingDocument" value="Governing Document (upload PDF)" required />
                <input type="file" id="governingDocument" name="governingDocument" accept=".pdf"
                    class="w-full rounded-xl border-gray-300 focus:ring-teal-500" />
                <x-input-error :messages="$errors->get('governingDocument')" class="text-sm text-red-500" />


                <!-- Charity Image Gallery Upload -->
                {{-- <div class="space-y-1"> --}}
                    <x-input-label for="images" value="Upload Charity Images" />
                    <input type="file" id="images" name="images[]" accept="image/*" multiple
                        class="w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500" />
                    <x-input-error :messages="$errors->get('images')" class="text-sm text-red-500 mt-1" />
                {{-- </div> --}}

                <x-recaptcha />
            </div>
