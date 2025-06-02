<div class="container mx-auto mt-8 px-4">
    @if ($campaigns->isEmpty())
        <p class="text-center text-gray-500">No campaigns available.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($campaigns as $campaign)
                @if ($campaign->approved_by === 1)
                <a href="{{ route('personal_campaigns.show', $campaign->id) }}" class="block">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
                        @php
                            $campaignImage = $campaign->medias
                                ->where('type.name', 'image')
                                ->first();
                        @endphp
                        <img src="{{ $campaignImage ? asset('storage/' . $campaignImage->url) : asset('images/default-campaign.jpg') }}"
                             alt="{{ $campaign->title }}"
                             class="w-full h-48 object-cover object-center">

                        <div class="p-6">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center text-green-600 font-semibold text-sm mb-2">
                                    <span class="flex items-center justify-center w-5 h-5 mr-2 rounded-full border-2 border-green-600 text-green-600 select-none">
                                        ✓
                                    </span>
                                     <span>VERIFIED</span>

                                </div>
                                <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                    {{ $campaign->goal_amount > 0 ? intval(($campaign->current_amount / $campaign->goal_amount) * 100) : 0 }}%
                                    Funded
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2">
                                {{ \Illuminate\Support\Str::limit($campaign->title, 20) }}
                            </h3>

                            <p class="text-sm text-gray-700 mb-4">
                                {{ \Illuminate\Support\Str::limit($campaign->description, 100) }}
                            </p>

                            <p class="text-sm text-gray-500 mb-3">
                                By {{ $campaign->user->name ?? 'Unknown' }}
                            </p>

                            <div class="mb-3">
                                <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                    <span>${{ number_format($campaign->current_amount, 2) }}</span>
                                    <span>${{ number_format($campaign->goal_amount, 2) }}</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-teal-600 h-2.5 rounded-full"
                                        style="width: {{ $campaign->goal_amount > 0 ? min(100, ($campaign->current_amount / $campaign->goal_amount) * 100) : 0 }}%">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                @endif
            @endforeach
        </div>
    @endif
</div>
