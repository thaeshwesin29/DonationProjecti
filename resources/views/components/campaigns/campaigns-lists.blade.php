
@php
    $campaigns = $campaigns ?? ($personalCampaigns ?? ($charityCampaigns ?? ($charityCausesCampaigns ?? [])));
@endphp
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach ($campaigns as $campaign)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
            <img src="{{ $campaign['image'] }}" alt="{{ $campaign['title'] }}"
                class="w-full h-48 object-cover object-center">
            <div class="p-6">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center text-green-600 font-semibold text-sm mb-2">
                        <span
                            class="flex items-center justify-center w-5 h-5 mr-2 rounded-full border-2 border-green-600 text-green-600 select-none">
                            ✓
                        </span>
                        VERIFIED
                    </div>
                    <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                        {{ $campaign['percent_funded'] }}% Funded
                    </span>
                </div>
                <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2">
                    {{ $campaign['title'] }}
                </h3>
                <p class="text-sm text-gray-700 mb-4">
                    {{ $campaign['description'] }}
                </p>
                <p class="text-sm text-gray-500 mb-3">By {{ $campaign['author'] }}</p>
                <div class="mb-3">
                    <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                        <span>${{ number_format($campaign['amount_raised']) }}</span>
                        <span>${{ number_format($campaign['goal']) }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-teal-600 h-2.5 rounded-full" style="width: {{ $campaign['percent_funded'] }}%">
<!-- Campaign List -->
<div class="container mx-auto mt-8 px-4">
    <h1 class="text-2xl font-bold text-center mb-10">Personal campaigns</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @for ($i = 0; $i < 8; $i++)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1501594907352-04cda38ebc29?w=600&auto=format&fit=crop&q=60"
                    alt="Myanmar Student" class="w-full h-48 object-cover object-center">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex items-center text-green-600 font-semibold text-sm mb-2">
                            <span
                                class="flex items-center justify-center w-5 h-5 mr-2 rounded-full border-2 border-green-600 text-green-600 select-none">
                                ✓
                            </span>
                            VERIFIED
                        </div>
                        <span class="bg-teal-100 text-teal-800 text-xs font-medium px-2.5 py-0.5 rounded-full">74%
                            Funded</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 leading-snug mb-2">Support My University Education in
                        Yangon</h3>
                    <p class="text-sm text-gray-700 mb-4">
                        I'm a second-year engineering student from Mandalay and need help covering tuition and basic
                        expenses. Your help keeps my dream alive.
                    </p>
                    <p class="text-sm text-gray-500 mb-3">By Thura Aung</p>
                    <div class="mb-3">
                        <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                            <span>$1,850</span>
                            <span>$2,500</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                            <div class="bg-teal-600 h-2.5 rounded-full" style="width: 74%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
        @endfor
    </div>
