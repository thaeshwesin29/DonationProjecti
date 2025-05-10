 <!-- Category Tabs - Fixed Version -->
 <div class="bg-white shadow-sm sticky top-14 z-10">
     <div class="container mx-auto px-4">
         <div class="flex justify-center border-b border-gray-200">
             <div class="flex w-full md:w-2/3">
                 <a href="{{ route('personalCampagins') }}"
                     class="w-1/3 px-4 py-4 font-medium text-center transition-colors duration-200
                          {{ request()->routeIs('personalCampagins') ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">
                     Personal Campaigns
                 </a>

                 <a href="{{ route('charityCampagins') }}"
                     class="w-1/3 px-4 py-4 font-medium text-center transition-colors duration-200
                          {{ request()->routeIs('charityCampagins') ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">
                     Charity Campaigns
                 </a>

                 <a href="{{ route('charityCauses') }}"
                     class="w-1/3 px-4 py-4 font-medium text-center transition-colors duration-200
                          {{ request()->routeIs('charityCauses') ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">
                     Charity Causes
                 </a>
             </div>
         </div>
     </div>
 </div>
