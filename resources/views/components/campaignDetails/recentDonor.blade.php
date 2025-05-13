 <div class="bg-white border p-4 rounded">

        <h3 class="text-lg font-semibold mb-2">Recent Donors</h3>
        <div class="space-y-2">
            @for ($i = 0; $i < 3; $i++)
            <div class="flex items-center space-x-2 text-sm text-gray-700">
                <div class="w-6 h-6 bg-gray-200 rounded-full"></div>
                <span>U Aung</span>
                <span>2lakhs</span>
                <span class="text-gray-400">· 1 minute ago</span>
            </div>
            @endfor
        </div>
        <p class="text-sm text-gray-500 mt-2"><strong>+200 givers</strong> have donated to this campaign</p>
    </div>
