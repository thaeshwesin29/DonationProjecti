@php
    $icons = [
        'https://cdn-icons-png.flaticon.com/512/809/809957.png',
        'https://cdn-icons-png.flaticon.com/512/3135/3135755.png',
        'https://cdn-icons-png.flaticon.com/512/564/564619.png',
        'https://cdn-icons-png.flaticon.com/512/616/616408.png',
        'https://cdn-icons-png.flaticon.com/512/1046/1046857.png',
        'https://cdn-icons-png.flaticon.com/512/2965/2965563.png',
        'https://cdn-icons-png.flaticon.com/512/1946/1946429.png',
        'https://cdn-icons-png.flaticon.com/512/1077/1077114.png',
        'https://cdn-icons-png.flaticon.com/512/190/190411.png',
        'https://cdn-icons-png.flaticon.com/512/3105/3105791.png',
    ];
@endphp

<section class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-800 mb-10 text-center">Categories</h2>

        <!-- Filter Tabs -->
        <div class="flex justify-center mb-10">
            <button onclick="setFilter('regular')" id="btn-regular"
                class="px-6 py-2 rounded-l-full border border-teal-600 text-teal-600 font-semibold bg-white hover:bg-teal-100 transition duration-200">
                Regular
            </button>
            <button onclick="setFilter('emergency')" id="btn-emergency"
                class="px-6 py-2 rounded-r-full border border-red-600 text-red-600 font-semibold bg-white hover:bg-red-100 transition duration-200">
                Emergency
            </button>
        </div>

        <div class="flex items-center justify-center gap-6">
            <!-- Left Arrow -->
            <button onclick="prevPage()" class="bg-white text-gray-700 hover:bg-gray-200 rounded-full p-3 shadow">
                &#8592;
            </button>

            <!-- Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8 w-full max-w-5xl">
                {{-- @foreach ($categories as $index => $category)
                    @php
                        $emergencyNames = ['Emergency'];
                        $isEmergency = in_array($category->name, $emergencyNames);
                    @endphp
                    <div class="category-item bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center transition hover:shadow-xl"
                        data-type="{{ $isEmergency ? 'emergency' : 'regular' }}">
                        <img src="{{ $icons[$index] ?? $icons[0] }}" alt="icon"
                            class="h-20 w-20 mb-4 object-contain">
                        <h3 class="text-lg font-bold text-gray-800">{{ $category->name }}</h3>
                    </div>
                @endforeach --}}

                <!-- Hardcoded Emergency Cards -->
                <div class="category-item bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center transition hover:shadow-xl"
                    data-type="emergency">
                    <img src="https://cdn-icons-png.flaticon.com/512/564/564619.png" alt="Emergency Icon"
                        class="h-20 w-20 mb-4 object-contain">
                    <h3 class="text-lg font-bold text-gray-800">Emergency</h3>
                </div>
                <div class="category-item bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center transition hover:shadow-xl"
                    data-type="emergency">
                    <img src="https://cdn-icons-png.flaticon.com/512/2965/2965563.png" alt="Fire Icon"
                        class="h-20 w-20 mb-4 object-contain">
                    <h3 class="text-lg font-bold text-gray-800">Fire</h3>
                </div>
            </div>

            <!-- Right Arrow -->
            <button onclick="nextPage()" class="bg-white text-gray-700 hover:bg-gray-200 rounded-full p-3 shadow">
                &#8594;
            </button>
        </div>
    </div>
</section>

<!-- Script -->
<script>
    const itemsPerPage = 4;
    let currentPage = 0;
    let currentFilter = 'regular';

    function updateView() {
        const items = document.querySelectorAll('.category-item');
        let visibleCount = 0;

        items.forEach((item) => {
            const type = item.getAttribute('data-type');
            if (type === currentFilter) {
                item.style.display = (visibleCount >= currentPage * itemsPerPage &&
                    visibleCount < (currentPage + 1) * itemsPerPage) ? 'flex' : 'none';
                visibleCount++;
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

        // Toggle button styles
        const regularBtn = document.getElementById('btn-regular');
        const emergencyBtn = document.getElementById('btn-emergency');

        if (type === 'regular') {
            regularBtn.classList.add('bg-teal-600', 'text-white');
            regularBtn.classList.remove('bg-white', 'text-teal-600');

            emergencyBtn.classList.remove('bg-red-600', 'text-white');
            emergencyBtn.classList.add('bg-white', 'text-red-600');
        } else {
            emergencyBtn.classList.add('bg-red-600', 'text-white');
            emergencyBtn.classList.remove('bg-white', 'text-red-600');

            regularBtn.classList.remove('bg-teal-600', 'text-white');
            regularBtn.classList.add('bg-white', 'text-teal-600');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        setFilter('regular');
    });
</script>
