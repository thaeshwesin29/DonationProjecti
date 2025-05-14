<div class="flex justify-between pt-8">
    {{-- Previous Button --}}
    <x-danger-button @click="prevStep" x-show="currentStep > 1">
        Previous
    </x-danger-button>

    <x-danger-button @click="nextStep" x-show="currentStep < steps.length" >
        Next
    </x-danger-button>

    <x-danger-button type="submit" x-show="currentStep === steps.length" >
        Submit
    </x-danger-button>
</div>
