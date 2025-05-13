@extends('layouts.app') {{-- or your layout --}}

@section('content')
    <section
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-teal-50 via-white to-coral-50 px-6 py-16 font-sans">
        <form x-data="charityForm()" method="POST" action="#" {{-- your route --}} enctype="multipart/form-data"
            novalidate class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl p-12 space-y-10 border border-teal-200">
            @csrf

            <h4 class="text-5xl font-extrabold text-center mb-12"
                style="background: linear-gradient(#14b8a6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Create A New Charity
            </h4>

            <!-- Progress Bar -->
            <div class="flex justify-between mb-12 relative">
                <template x-for="(step, index) in steps" :key="index">
                    <div class="flex-1 flex flex-col items-center relative">
                        <div :class="{
                            'bg-gradient-to-r from-teal-500 to-coral-400 text-white shadow-lg': currentStep === index +
                                1,
                            'bg-gray-300 text-gray-500': currentStep !== index + 1,
                            'scale-110': currentStep === index + 1,
                        }"
                            class="w-12 h-12 rounded-full flex items-center justify-center font-semibold text-lg transition-transform duration-300">
                            <template x-if="currentStep > index + 1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </template>
                            <template x-if="currentStep <= index + 1">
                                <span x-text="index + 1"></span>
                            </template>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-gray-600 select-none text-center max-w-[80px]"
                            x-text="step"></p>

                        <template x-if="index < steps.length - 1">
                            <div :class="{
                                'bg-gradient-to-r from-teal-500 to-coral-400': currentStep > index + 1,
                                'bg-gray-300': currentStep <= index + 1,
                            }"
                                class="absolute top-6 right-[-50%] w-full h-1 rounded-full transition-colors duration-300"
                                style="z-index: -1;"></div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Step 1 -->
            <div x-show="currentStep === 1" x-transition class="space-y-8">
                <div>
                    <x-input-label for="charityName" value="Charity Name" required />
                    <x-text-input id="charityName" name="charityName" type="text" value="{{ old('charityName') }}"
                        placeholder="Enter charity name" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('charityName')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="charitablePurpose" value="Charitable Purpose(s)" required />
                    <textarea id="charitablePurpose" name="charitablePurpose" rows="4"
                        placeholder="Describe the charity's purpose and public benefit"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500">{{ old('charitablePurpose') }}</textarea>
                    <x-input-error :messages="$errors->get('charitablePurpose')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="legalStructure" value="Legal Structure" required />
                    <select id="legalStructure" name="legalStructure"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500">
                        <option value="" disabled {{ old('legalStructure') ? '' : 'selected' }}>Select legal structure
                        </option>
                        <option {{ old('legalStructure') == 'Charitable Incorporated Organisation' ? 'selected' : '' }}>
                            Charitable Incorporated Organisation</option>
                        <option {{ old('legalStructure') == 'Trust' ? 'selected' : '' }}>Trust</option>
                        <option {{ old('legalStructure') == 'Association' ? 'selected' : '' }}>Association</option>
                        <option {{ old('legalStructure') == 'Company Limited by Guarantee' ? 'selected' : '' }}>Company
                            Limited by Guarantee</option>
                    </select>
                    <x-input-error :messages="$errors->get('legalStructure')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="contactEmail" value="Contact Email" required />
                    <x-text-input id="contactEmail" name="contactEmail" type="email" value="{{ old('contactEmail') }}"
                        placeholder="contact@example.com" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('contactEmail')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="dateOfEstablishment" value="Date of Establishment" required />
                    <x-text-input id="dateOfEstablishment" name="dateOfEstablishment" type="date"
                        value="{{ old('dateOfEstablishment') }}" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('dateOfEstablishment')" class="mt-1" />
                </div>
            </div>

            <!-- Step 2 -->
            <div x-show="currentStep === 2" x-transition class="space-y-8">
                <div>
                    <x-input-label for="trustees" value="Trustees / Board Members" required />
                    <textarea id="trustees" name="trustees" rows="4" placeholder="List names, DOB, contact info, and roles"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500">{{ old('trustees') }}</textarea>
                    <x-input-error :messages="$errors->get('trustees')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="bankDetails" value="Bank or Building Society Details" required />
                    <textarea id="bankDetails" name="bankDetails" rows="3"
                        placeholder="Provide bank name, account number, sort code, etc."
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500">{{ old('bankDetails') }}</textarea>
                    <x-input-error :messages="$errors->get('bankDetails')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="financialStatements" value="Financial Statements (upload PDF)" required />
                    <input type="file" id="financialStatements" name="financialStatements" accept=".pdf"
                        class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('financialStatements')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="governingDocument" value="Governing Document (upload PDF)" required />
                    <input type="file" id="governingDocument" name="governingDocument" accept=".pdf"
                        class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('governingDocument')" class="mt-1" />
                </div>
            </div>

            <!-- Step 3 -->
            <div x-show="currentStep === 3" x-transition class="space-y-8">
                <div>
                    <x-input-label for="taxRegistration" value="Tax Registration Number" />
                    <x-text-input id="taxRegistration" name="taxRegistration" type="text"
                        value="{{ old('taxRegistration') }}" placeholder="Tax ID or VAT number"
                        class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('taxRegistration')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="websiteURL" value="Website URL" />
                    <x-text-input id="websiteURL" name="websiteURL" type="url" value="{{ old('websiteURL') }}"
                        placeholder="https://example.org" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('websiteURL')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="operatingLocations" value="Operating Locations" />
                    <textarea id="operatingLocations" name="operatingLocations" rows="2"
                        placeholder="List physical addresses or areas of operation"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500">{{ old('operatingLocations') }}</textarea>
                    <x-input-error :messages="$errors->get('operatingLocations')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="address" value="Address" />
                    <textarea id="address" name="address" rows="3" placeholder="Physical address or headquarters location"
                        class="mt-1 block w-full rounded-xl border-gray-300 focus:ring-teal-500 focus:border-teal-500">{{ old('address') }}</textarea>
                    <x-input-error :messages="$errors->get('address')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="fitProperPersonDocs"
                        value="Fit and Proper Person Questionnaire and Photos (upload ZIP or PDF)" />
                    <input type="file" id="fitProperPersonDocs" name="fitProperPersonDocs" accept=".zip,.pdf"
                        class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('fitProperPersonDocs')" class="mt-1" />
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="flex justify-between mt-12">
                <button type="button" @click="prevStep" x-show="currentStep > 1" class="btn-secondary px-10 py-3">
                    Previous
                </button>

                <button type="button" @click="nextStep" x-show="currentStep < steps.length"
                    class="btn-primary px-10 py-3">
                    Next
                </button>

                <button type="submit" x-show="currentStep === steps.length" class="btn-primary px-10 py-3">
                    Submit
                </button>
            </div>
        </form>

        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

        <script>
            function charityForm() {
                return {
                    currentStep: 1,
                    steps: ["Basic Info", "Governance & Financials", "Additional Info"],
                    form: {},
                    errors: {},

                    validateStep() {
                        // Frontend validation can be added here if desired
                        return true;
                    },

                    nextStep() {
                        if (this.validateStep()) {
                            this.currentStep++;
                            window.scrollTo({
                                top: 0,
                                behavior: "smooth"
                            });
                        }
                    },

                    prevStep() {
                        if (this.currentStep > 1) {
                            this.currentStep--;
                            window.scrollTo({
                                top: 0,
                                behavior: "smooth"
                            });
                        }
                    },

                    submitForm() {
                        // Let the form submit normally to backend for validation
                        this.$el.submit();
                    }
                };
            }
        </script>

        <style>
            /* Example button styles, replace with your own or Tailwind utilities */
            .btn-primary {
                @apply bg-gradient-to-r from-teal-500 to-coral-400 hover:from-teal-600 hover:to-coral-500 text-white font-semibold rounded-full shadow-lg transition;
            }

            .btn-secondary {
                @apply bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-full transition;
            }
        </style>
    </section>
@endsection
