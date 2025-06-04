<div class="min-h-screen bg-indigo-50 flex items-center justify-center px-6 py-16">
    <div class="bg-white rounded-2xl shadow-xl max-w-5xl w-full grid grid-cols-1 md:grid-cols-2 overflow-hidden">

        <!-- Left: Image and Charity Info -->
        <div class="relative bg-indigo-100 flex flex-col justify-center items-center p-8">
            <img src="https://cdn.pixabay.com/photo/2020/02/19/06/23/earth-4861456_1280.jpg" alt="Fundraiser Event Poster"
                class="max-h-[480px] object-contain rounded-xl shadow-md" />
            <div class="mt-8 text-center max-w-xs text-teal-900 font-semibold text-lg leading-relaxed">
                <p>Join us in making a difference for our planet and communities. Your donation empowers change and
                    hope.</p>
            </div>
        </div>

        <!-- Right: Donation Form -->
        <div class="p-10 md:p-14 bg-white flex flex-col justify-center">
            <h2 class="text-3xl font-bold text-teal-700 mb-8 text-center">Make a Donation</h2>

            <form method="POST" action="#" class="space-y-6" novalidate>
                @csrf

                <!-- Your Name -->
                <div>
                    <x-input-label for="name" :value="__('messages.full_name')" required />
                    <x-text-input id="name" name="name" type="text"  placeholder="{{ __('messages.full_name_placeholder') }}" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>

                <!-- Phone Number -->
                <div>
                    <x-input-label for="phone" :value="__('messages.phone')" required />
                    <x-text-input id="phone" name="phone" type="tel" placeholder="{{ __('messages.phone_placeholder') }}" required />
                    <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                </div>

                <!-- Donate To -->
                @php
                    $fundOptions = [
                        'fundraiser' => 'Fundraiser',
                        'operation' => 'Operation Team',
                    ];
                @endphp

                <div>
                    <x-input-label for="fund" :value="__('Donate To')" />
                    <x-select id="fund" name="fund" :options="$fundOptions" :selected="old('fund', 'fundraiser')" label="Donate To"/>
                    <x-input-error :messages="$errors->get('fund')" class="mt-1" />
                </div>


                <!-- Amount -->
                <div>
                    <x-input-label for="amount" :value="__('Amount')" />
                    <div class="flex items-center space-x-3">
                        <x-text-input id="amount" name="amount" type="number" placeholder="Enter amount"
                            min="1" required />
                        <span class="text-gray-600 font-medium">MMK</span>
                    </div>
                    <x-input-error :messages="$errors->get('amount')" class="mt-1" />
                </div>

                <!-- Payment Method -->
<fieldset class="mt-4">
  <legend class="text-sm font-semibold text-gray-700 mb-3">Payment Method</legend>
  <div class="grid grid-cols-2 gap-4 text-gray-700 text-sm">

    <label class="flex items-center space-x-2 cursor-pointer">
      <input type="radio" name="method" value="cash" class="h-4 w-4 text-teal-600" />
      <!-- Cash icon SVG -->
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 12v7a3 3 0 003 3h10a3 3 0 003-3v-7" />
      </svg>
      <span>Cash</span>
    </label>

    <label class="flex items-center space-x-2 cursor-pointer">
      <input type="radio" name="method" value="kpay" checked class="h-4 w-4 text-teal-600" />
      <!-- KPay logo -->
      <img src="images/kbzpay.png" alt="KPay" class="h-5 w-5 object-contain" />
      <span>Kpay</span>
    </label>

    <label class="flex items-center space-x-2 cursor-pointer">
      <input type="radio" name="method" value="wavepay" class="h-4 w-4 text-teal-600" />
      <!-- WavePay logo -->
      <img src="images/wavepay.png" alt="Wavepay" class="h-5 w-5 object-contain" />
      <span>Wavepay</span>
    </label>

    <label class="flex items-center space-x-2 cursor-pointer">
      <input type="radio" name="method" value="bank" class="h-4 w-4 text-teal-600" />
      <!-- Bank icon SVG -->
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10l9-7 9 7v7a3 3 0 01-3 3H6a3 3 0 01-3-3v-7z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V10h6v11" />
      </svg>
      <span>Bank</span>
    </label>

  </div>
  <x-input-error :messages="$errors->get('method')" class="mt-1" />
</fieldset>



                <!-- Submit Button -->
                <div>
                    <x-primary-button
                        class="w-full py-3 font-semibold text-white bg-teal-600 hover:bg-teal-700 rounded-lg transition duration-300">
                        Continue
                    </x-primary-button>
                </div>

                <!-- Note -->
                <p class="text-center text-xs text-gray-500 mt-6">
                    You can also donate a smaller amount that you're comfortable with. Every bit helps.
                </p>
            </form>
        </div>
    </div>
</div>
