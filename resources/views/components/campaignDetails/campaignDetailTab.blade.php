
<div class="flex border-b mb-4 space-x-4 text-lg font-semibold" id="tabs">
    <div class="px-4 py-2">
        <a href="{{ route('campaignStory') }}"
           class="block px-4 py-2 no-underline text-center transition-colors duration-200
           {{ request()->routeIs('campaignStory') ? 'border-b-2 border-gray-800 text-gray-800' : 'text-gray-500 hover:text-gray-800' }}">
            Stories
        </a>
    </div>

    <div class="px-4 py-2 relative">
        <a href="{{ route('campaignUpdate') }}"
           class="block px-4 py-2 no-underline text-center transition-colors duration-200
           {{ request()->routeIs('campaignUpdate') ? 'border-b-2 border-gray-800 text-gray-800' : 'text-gray-500 hover:text-garay-800' }}">
            Updates
        </a>
        <span class="bg-gray-700 text-white rounded-full text-xs px-2 absolute top-0 right-0 mt-1 mr-1">4</span>
    </div>

    <div class="px-4 py-2">
        <a href="{{ route('campaignDonation') }}"
           class="block px-4 py-2 no-underline text-center transition-colors duration-200
           {{ request()->routeIs('campaignDonation') ? 'border-b-2 border-gray-800 text-gray-800' : 'text-gray-500 hover:text-gray-800' }}">
            Donations
        </a>
    </div>
</div>

