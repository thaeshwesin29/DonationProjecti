<!-- Campaigns Section -->
<section id="campaigns" class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Left-aligned Heading with smaller font -->
        <div class="mb-16">
            <h2 class="mt-4 text-2xl sm:text-4xl font-bold text-gray-900 text-left">Featured Charity Campaigns</h2>
        </div>

        <!-- Campaign Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Campaign Card 1 -->
            @foreach ($campaigns->random(3) as $campaign)
                <div
                    class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
                    <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?w=600&auto=format&fit=crop&q=60"
                        alt="Myanmar Student" class="w-full h-48 object-cover object-center">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-3">
                            <div class="flex items-center text-green-600 font-semibold text-sm mb-2">
                                <span
                                    class="flex items-center justify-center w-5 h-5 mr-2 rounded-full border-2 border-green-600 text-green-600 select-none">
                                    ✓
                                </span>
                                @if ($campaign->approved_by === 1)
                                    VERIFIED
                                @else
                                    <span class="text-red-600">NOT VERIFIED</span>
                                @endif
                            </div>
                            <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">74%
                                Funded</span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2">{{ $campaign->title }}</h3>
                        <p class="text-sm text-gray-700 mb-4">
                            {{ $campaign->description }}
                        </p>
                        <p class="text-sm text-gray-500 mb-3">By {{ $campaign->user->name }}</p>
                        <div class="mb-3">
                            <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                <span>$ {{ $campaign->current_amount }}</span>
                                <span>${{ $campaign->goal_amount }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2.5">
                                <div class="bg-teal-600 h-2.5 rounded-full" style="width: 74%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Centered CTA Button -->
        <div class="mt-14 flex justify-center">
            <button
                class="px-8 py-3 bg-gray-900 text-white font-semibold rounded-lg hover:bg-gray-800 transition duration-300 transform hover:scale-105 shadow-lg">
                Explore All Campaigns
                <span class="ml-2">→</span>
            </button>
        </div>

    </div>
</section>
