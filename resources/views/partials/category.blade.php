 {{-- <section class="py-16 bg-gray-100">
     <div class="max-w-7xl mx-auto px-4">
         <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Categories</h2>

         <div class="flex flex-wrap items-center justify-center gap-4">
             <!-- Left Arrow (White) -->
             <button onclick="prevPage()" class="bg-white text-gray-700 hover:bg-gray-200 rounded-full p-3 shadow">
                 &#8592;
             </button>

             <!-- Categories Grid -->
             <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 flex-grow max-w-full" id="categories">
                 @foreach ([['title' => 'Medical', 'icon' => 'https://cdn-icons-png.flaticon.com/512/809/809957.png'], ['title' => 'Education', 'icon' => 'https://cdn-icons-png.flaticon.com/512/3135/3135755.png'], ['title' => 'Emergency', 'icon' => 'https://cdn-icons-png.flaticon.com/512/564/564619.png'], ['title' => 'Animal', 'icon' => 'https://cdn-icons-png.flaticon.com/512/616/616408.png'], ['title' => 'Food Aid', 'icon' => 'https://cdn-icons-png.flaticon.com/512/1046/1046857.png'], ['title' => 'Children', 'icon' => 'https://cdn-icons-png.flaticon.com/512/2965/2965563.png']] as $index => $category)
                     <a href="{{ url('/campaigns?category=' . urlencode($category['title'])) }}"
                         class="category-item block no-underline w-full" data-index="{{ $index }}">
                         <div
                             class="bg-white rounded-2xl shadow-md p-6 text-center hover:shadow-xl hover:-translate-y-1 transition duration-300">
                             <div
                                 class="flex items-center justify-center h-16 w-16 mx-auto rounded-full bg-indigo-50 hover:bg-indigo-100 transition duration-300">
                                 <img src="{{ $category['icon'] }}" alt="{{ $category['title'] }}" class="h-10 w-10">
                             </div>
                             <h3
                                 class="mt-4 text-md font-semibold text-gray-800 hover:text-indigo-600 transition duration-300">
                                 {{ $category['title'] }}
                             </h3>
                         </div>
                     </a>
                 @endforeach
             </div>

             <!-- Right Arrow (White) -->
             <button onclick="nextPage()" class="bg-white text-gray-700 hover:bg-gray-200 rounded-full p-3 shadow">
                 &#8594;
             </button>
         </div>
     </div>
 </section>

 <script>
     const itemsPerPage = 4;
     let currentPage = 0;

     function updateView() {
         const items = document.querySelectorAll('.category-item');
         items.forEach((item, index) => {
             item.style.display = (index >= currentPage * itemsPerPage && index < (currentPage + 1) *
                     itemsPerPage) ?
                 'block' :
                 'none';
         });
     }

     function nextPage() {
         const items = document.querySelectorAll('.category-item');
         const maxPage = Math.floor((items.length - 1) / itemsPerPage);
         if (currentPage < maxPage) {
             currentPage++;
             updateView();
         }
     }

     function prevPage() {
         if (currentPage > 0) {
             currentPage--;
             updateView();
         }
     }

     document.addEventListener('DOMContentLoaded', updateView);
 </script> --}}
 <section class="py-16 bg-gray-100">
  <div class="max-w-7xl mx-auto px-4">
    <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">Categories</h2>

    <!-- Filter Tabs -->
    <div class="flex justify-center mb-8">
      <button onclick="setFilter('regular')" id="btn-regular"
              class="px-6 py-2 rounded-l-full border border-teal-600 text-teal-600 font-medium bg-white hover:bg-teal-100 transition duration-200">
        Regular
      </button>
      <button onclick="setFilter('emergency')" id="btn-emergency"
              class="px-6 py-2 rounded-r-full border border-red-600 text-red-600 font-medium bg-white hover:bg-red-100 transition duration-200">
        Emergency
      </button>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-4">
      <!-- Left Arrow -->
      <button onclick="prevPage()" class="bg-white text-gray-700 hover:bg-gray-200 rounded-full p-3 shadow">
        &#8592;
      </button>

      <!-- Categories Grid -->
      <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 flex-grow max-w-full" id="categories">
        @foreach ([
          ['title' => 'Medical', 'icon' => 'https://cdn-icons-png.flaticon.com/512/809/809957.png', 'type' => 'regular'],
          ['title' => 'Education', 'icon' => 'https://cdn-icons-png.flaticon.com/512/3135/3135755.png', 'type' => 'regular'],
          ['title' => 'Emergency', 'icon' => 'https://cdn-icons-png.flaticon.com/512/564/564619.png', 'type' => 'emergency'],
          ['title' => 'Animal', 'icon' => 'https://cdn-icons-png.flaticon.com/512/616/616408.png', 'type' => 'regular'],
          ['title' => 'Food Aid', 'icon' => 'https://cdn-icons-png.flaticon.com/512/1046/1046857.png', 'type' => 'regular'],
          ['title' => 'Children', 'icon' => 'https://cdn-icons-png.flaticon.com/512/2965/2965563.png', 'type' => 'regular'],
        ] as $index => $category)
        <a href="{{ url('/campaigns?category=' . urlencode($category['title'])) }}"
           class="category-item block no-underline w-full"
           data-index="{{ $index }}"
           data-type="{{ $category['type'] }}">
          <div class="bg-white rounded-2xl shadow-md p-6 text-center hover:shadow-xl hover:-translate-y-1 transition duration-300">
            <div class="flex items-center justify-center h-16 w-16 mx-auto rounded-full bg-indigo-50 hover:bg-indigo-100 transition duration-300">
              <img src="{{ $category['icon'] }}" alt="{{ $category['title'] }}" class="h-10 w-10">
            </div>
            <h3 class="mt-4 text-md font-semibold text-gray-800 hover:text-indigo-600 transition duration-300">
              {{ $category['title'] }}
            </h3>
          </div>
        </a>
        @endforeach
      </div>

      <!-- Right Arrow -->
      <button onclick="nextPage()" class="bg-white text-gray-700 hover:bg-gray-200 rounded-full p-3 shadow">
        &#8594;
      </button>
    </div>
  </div>
</section>

<script>
  const itemsPerPage = 4;
  let currentPage = 0;
  let currentFilter = 'regular';

  function updateView() {
    const items = document.querySelectorAll('.category-item');
    let visibleItems = 0;

    items.forEach((item) => {
      const type = item.getAttribute('data-type');
      if (type === currentFilter) {
        item.style.display = (visibleItems >= currentPage * itemsPerPage && visibleItems < (currentPage + 1) * itemsPerPage) ? 'block' : 'none';
        visibleItems++;
      } else {
        item.style.display = 'none';
      }
    });
  }

  function nextPage() {
    const count = document.querySelectorAll(`.category-item[data-type="${currentFilter}"]`).length;
    const maxPage = Math.floor((count - 1) / itemsPerPage);
    if (currentPage < maxPage) {
      currentPage++;
      updateView();
    }
  }

  function prevPage() {
    if (currentPage > 0) {
      currentPage--;
      updateView();
    }
  }

  function setFilter(type) {
    currentFilter = type;
    currentPage = 0;
    updateView();

    // UI toggle for button styles
    document.getElementById('btn-regular').classList.toggle('bg-teal-600', type === 'regular');
    document.getElementById('btn-regular').classList.toggle('text-white', type === 'regular');
    document.getElementById('btn-regular').classList.toggle('bg-white', type !== 'regular');
    document.getElementById('btn-regular').classList.toggle('text-teal-600', type !== 'regular');

    document.getElementById('btn-emergency').classList.toggle('bg-red-600', type === 'emergency');
    document.getElementById('btn-emergency').classList.toggle('text-white', type === 'emergency');
    document.getElementById('btn-emergency').classList.toggle('bg-white', type !== 'emergency');
    document.getElementById('btn-emergency').classList.toggle('text-red-600', type !== 'emergency');
  }

  document.addEventListener('DOMContentLoaded', () => {
    setFilter('regular');
  });
</script>
