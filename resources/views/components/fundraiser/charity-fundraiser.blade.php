<div class="min-h-screen flex flex-col lg:flex-row bg-gray-50">
   <!-- Left: Image -->
<div class="hidden lg:flex w-full lg:w-1/2 bg-indigo-100 items-center justify-center relative">
    <img src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&auto=format&fit=crop&q=60"
        class="absolute inset-0 w-full h-full object-cover opacity-30" alt="Charity Banner">



    <!-- Overlay Content -->
    <div class="relative z-10 text-center p-10 bg-white/30 backdrop-blur-sm rounded-xl shadow-xl">
        <!-- Back Button ABOVE overlay -->
    <a href="{{ route('startFundraiser') }}"
       class="absolute top-5 left-5 text-indigo-800 text-lg font-semibold bg-white px-4 py-2 rounded-lg shadow-lg
              hover:bg-indigo-100 hover:scale-105 transition-all duration-300 ease-in-out z-20">
        &larr; Back
    </a>
        <h2 class="text-4xl font-bold text-indigo-800 mb-3">Inspire Hope</h2>
        <p class="text-indigo-700 text-md max-w-md mx-auto">
            Create a fundraiser, support causes, and bring kindness to the world - one campaign at a time.
        </p>
    </div>
</div>


    <!-- Right: Form -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6">
        <form method="POST" action="#" enctype="multipart/form-data"
            class="w-full max-w-2xl bg-white p-8 rounded-2xl shadow-md space-y-6">
            @csrf

            <h2 class="text-2xl font-bold text-indigo-700 text-center">Start a Charity Fundraiser</h2>

            <!-- Campaign Title -->
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Campaign Title</label>
                <input id="title" name="title" type="text" required
                    class="w-full px-4 py-3 rounded-md border border-gray-300 focus:ring-2 focus:ring-indigo-500 bg-gray-50">
            </div>

            <!-- Category -->
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select id="category" name="category"
                    class="w-full px-4 py-3 rounded-md border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-indigo-500"
                    required>
                    <option disabled selected>-- Select Category --</option>
                    <option value="Health">Health</option>
                    <option value="Education">Education</option>
                    <option value="Environment">Environment</option>
                    <option value="Disaster Relief">Disaster Relief</option>
                    <!-- Add more categories here -->
                </select>
            </div>

            <!-- Charity Name -->
            <div>
                <label for="charity" class="block text-sm font-medium text-gray-700 mb-1">Charity Name</label>
                <select id="charity" name="charity"
                    class="w-full px-4 py-3 rounded-md border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-indigo-500"
                    required>
                    <option disabled selected>-- Select Charity --</option>
                    <!-- Populate based on category selection (optional with JS) -->
                    <option>Red Cross</option>
                    <option>HealthAid Foundation</option>
                    <option>Teach for Myanmar</option>
                    <option>Green Earth Alliance</option>
                    <option>Rapid Response Team</option>
                </select>
            </div>

            <!-- Currency & Amount -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="currency" class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                    <select id="currency" name="currency"
                        class="w-full px-4 py-3 rounded-md border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-indigo-500"
                        required>
                        <option>MMK</option>
                        <option>USD</option>
                    </select>
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Target Amount</label>
                    <input id="amount" name="amount" type="number" min="0"
                        class="w-full px-4 py-3 rounded-md border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-indigo-500"
                        required>
                </div>
            </div>

            <!-- End Date -->
            <div>
                <label for="end_date" class="block text-sm font-medium text-gray-700 mb-1">Campaign End Date</label>
                <input id="end_date" name="end_date" type="date"
                    class="w-full px-4 py-3 rounded-md border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-indigo-500"
                    required>
            </div>

            <!-- Upload Image -->
            <div>
                <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Upload Image</label>
                <input id="image" name="image" type="file" accept="image/*"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0 file:text-sm file:font-semibold
                              file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"
                    required>
            </div>

            <!-- Upload Video -->
            <div>
                <label for="video" class="block text-sm font-medium text-gray-700 mb-1">Upload Video</label>
                <input id="video" name="video" type="file" accept="video/*"
                    class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4
                              file:rounded-full file:border-0 file:text-sm file:font-semibold
                              file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <!-- Story -->
            <div>
                <label for="story" class="block text-sm font-medium text-gray-700 mb-1">Campaign Story</label>
                <textarea id="story" name="story" rows="4"
                    class="w-full px-4 py-3 rounded-md border border-gray-300 bg-gray-50 focus:ring-2 focus:ring-indigo-500"
                    placeholder="Describe your goal, mission, and why this matters..." required></textarea>
            </div>

            <!-- Submit -->
            <div>
                <button type="submit"
                    class="w-full py-3 px-6 rounded-lg text-white bg-indigo-600 hover:bg-indigo-700 transition text-lg font-semibold">
                    Launch Fundraiser 🚀
                </button>
            </div>
        </form>
    </div>
</div>
