<div class="min-h-screen bg-indigo-100 flex items-center justify-center px-4 py-12">
  <div class="bg-blue-200 rounded-xl shadow-md w-full max-w-5xl grid grid-cols-1 md:grid-cols-2 overflow-hidden mt-12">

    <!-- Left Image -->
    <div class="bg-white flex justify-center items-center p-6">
      <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRK94cw0PN_OXuBxiva_5oIcmOXuZveOs0POg&s" alt="Fundraiser Event Poster" class="max-h-[500px] object-contain">
    </div>

    <!-- Right Form -->
    <div class="bg-gray-100 p-8 md:p-10">
      <h2 class="text-xl font-semibold text-center text-gray-800 mb-6">Make a Donation</h2>

      <form method="POST" action="#" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Your name</label>
          <input type="text" name="name" value="Mya Mya" required
                 class="w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-indigo-300 px-4 py-2">
        </div>

        <!-- Phone Number -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Your Ph no.</label>
          <input type="text" name="phone" value="096788*****" required
                 class="w-full rounded-md border-gray-300 shadow-sm focus:ring focus:ring-indigo-300 px-4 py-2">
        </div>

        <!-- Donate To -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Donate to:</label>
          <select name="fund" class="w-full rounded-md border-gray-300 shadow-sm px-4 py-2">
            <option value="fundraiser" selected>Fundraiser</option>
             <option value="fundraiser" selected>Operation Team</option>
            <!-- Add more options as needed -->
          </select>
        </div>

        <!-- Amount -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Custom Amount</label>
          <div class="flex items-center">
            <input type="number" name="amount" placeholder="Enter amount" required
                   class="flex-grow rounded-md border-gray-300 shadow-sm px-4 py-2 focus:ring focus:ring-indigo-300">
            <span class="ml-2 text-gray-600">MMK</span>
          </div>
        </div>

        <!-- Payment Method -->
        <div class="flex items-center gap-4 mt-4">
          <label class="flex items-center space-x-2">
            <input type="checkbox" name="method[]" value="cash" class="h-4 w-4 text-indigo-600">
            <span>Cash</span>
          </label>
          <label class="flex items-center space-x-2">
            <input type="checkbox" name="method[]" value="kpay" checked class="h-4 w-4 text-indigo-600">
            <span>Kpay</span>
          </label>
          <label class="flex items-center space-x-2">
            <input type="checkbox" name="method[]" value="wavepay" class="h-4 w-4 text-indigo-600">
            <span>Wavepay</span>
          </label>
          <label class="flex items-center space-x-2">
            <input type="checkbox" name="method[]" value="bank" class="h-4 w-4 text-indigo-600">
            <span>Bank</span>
          </label>
        </div>

        <!-- Submit Button -->
        <div class="mt-6">
          <button type="submit"
                  class="w-full bg-gray-700 text-white rounded-md py-2 font-semibold hover:bg-gray-800 transition">
            Continue
          </button>
        </div>

        <!-- Note -->
        <p class="text-center text-xs text-gray-600 mt-4">
          You can also donate at smaller amount that you're more comfortable with. Every little bit helps.
        </p>
      </form>
    </div>
  </div>
</div>
