@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-50 flex">

        <!-- Left: Hero Section with Clean Layout -->
        <div class="hidden lg:flex w-1/2 items-center justify-center relative bg-indigo-100 overflow-hidden">
            <!-- Soft Background Image -->
            <img src="{{ asset('https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=600&auto=format&fit=crop&q=60&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8ZG9uYXRpb258ZW58MHx8MHx8fDA%3D') }}"
                alt="Campaign Background" class="absolute inset-0 w-full h-full object-cover opacity-25" />

            <!-- Foreground Content Card: Modern Redesign -->
            <div
                class="relative z-10 bg-white/10 shadow-2xl rounded-3xl px-10 py-12 max-w-md text-left backdrop-blur-lg border border-indigo-100 ring-1 ring-indigo-200/30">

                <a href="{{ route('startFundraiser') }}"
                    class="absolute top-5 left-5 text-indigo-800 text-lg font-semibold bg-white px-4 py-2 rounded-lg shadow-lg
              hover:bg-indigo-100 hover:scale-105 transition-all duration-300 ease-in-out z-20">
                    &larr; Back
                </a>

                <!-- Headline -->
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-800 leading-snug mb-4">
                    Make Real Impact, <br class="hidden sm:inline" /> One Campaign at a Time
                </h1>

                <!-- Supporting Text -->
                <p class="text-gray-600 text-base leading-relaxed mb-6">
                    Design campaigns that speak to hearts. Share your mission, rally supporters, and bring your ideas to
                    life.
                </p>


            </div>

        </div>



        <!-- Right: Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8">
            <form method="POST" action="#" enctype="multipart/form-data"
                class="w-full max-w-2xl bg-white rounded-2xl shadow-xl px-10 py-12 space-y-6">
                @csrf

                <!-- Header -->
                <div class="text-center">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">New Campaign</h2>
                    <p class="text-gray-500">Start making a difference today</p>
                </div>

                <!-- Campaign Title -->
                <div>
                    <x-input-label for="title" :value="__('Campaign Title')" />
                    <x-text-input id="title" name="title" type="text" placeholder="Amazing Project 2024"
                        class="w-full" />
                    <x-input-error :messages="$errors->get('title')" class="mt-1" />
                </div>

                <!-- Category -->
                <div>
                    <x-input-label for="category" :value="__('Category')" />
                    <select id="category" name="category"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option disabled selected>Select Category</option>
                        <option>Education</option>
                        <option>Healthcare</option>
                        <option>Environment</option>
                    </select>
                    <x-input-error :messages="$errors->get('category')" class="mt-1" />
                </div>

                <!-- Member Type -->
                <div>
                    <x-input-label for="member_type" :value="__('Member Type')" />
                    <select id="member_type" name="member_type"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                        <option disabled selected>Select Type</option>
                        <option>Friend</option>
                        <option>Family</option>
                    </select>
                    <x-input-error :messages="$errors->get('member_type')" class="mt-1" />
                </div>

                <!-- Currency & Target -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <x-input-label for="currency" :value="__('Currency')" />
                        <select id="currency" name="currency"
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500">
                            <option>MMK</option>
                            <option>USD</option>
                        </select>
                        <x-input-error :messages="$errors->get('currency')" class="mt-1" />
                    </div>
                    <div>
                        <x-input-label for="target" :value="__('Target Amount')" />
                        <x-text-input id="target" name="target" type="number" placeholder="500000" class="w-full" />
                        <x-input-error :messages="$errors->get('target')" class="mt-1" />
                    </div>
                </div>

                <!-- Campaign Duration -->
                <div>
                    <x-input-label for="duration" :value="__('Campaign End Date')" />
                    <x-text-input id="duration" name="duration" type="date" class="w-full" />
                    <x-input-error :messages="$errors->get('duration')" class="mt-1" />
                </div>

                <!-- Media Uploads -->
                <div>
                    <x-input-label for="image" :value="__('Image Upload')" />
                    <input type="file" name="image"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded-lg file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                    <x-input-error :messages="$errors->get('image')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="video" :value="__('Video Upload')" />
                    <input type="file" name="video"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:border-0 file:rounded-lg file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" />
                    <x-input-error :messages="$errors->get('video')" class="mt-1" />
                </div>

                <!-- Description -->
                <div>
                    <x-input-label for="description" :value="__('Campaign Story')" />
                    <textarea id="description" name="description" rows="4"
                        class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Tell your compelling story..."></textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>

                <!-- Terms -->
                <div class="flex items-start">
                    <input type="checkbox" name="terms" id="terms"
                        class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                    <label for="terms" class="ml-2 text-sm text-gray-600">
                        I agree to the <a href="#" class="text-indigo-600 underline">terms and conditions</a>
                    </label>
                </div>

                <!-- Submit -->
                <x-primary-button class="w-full py-4 text-lg justify-center">
                    Launch Campaign 🚀
                </x-primary-button>

            </form>
        </div>
    </div>
@endsection
