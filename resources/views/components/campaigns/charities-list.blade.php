<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @foreach ($charities as $charity)
        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition duration-500 hover:scale-105">
            <img src="https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D"
                alt="{{ $charity->name }}" class="w-full h-48 object-cover object-center">

            <div class="p-6">
                <h3 class="text-lg font-bold text-teal-700 leading-snug mb-2">
                    Name: {{ \Illuminate\Support\Str::limit($charity->name, 25) }}
                </h3>

                <p class="text-sm text-sky-800 font-semibold mb-3">
                    Purpose: {{ \Illuminate\Support\Str::limit($charity->purpose, 100) }}
                </p>

                <p class="text-sm font-semibold text-indigo-700 mb-2">
                    Board Members: {{ $charity->board_member }}
                </p>

                <p class="text-sm font-semibold text-gray-800 mb-2">
                    Email: <span class="text-blue-700">{{ $charity->company_email }}</span>
                </p>

                <p class="text-sm font-semibold text-gray-800 mb-2">
                    Phone: <span class="text-green-700">{{ $charity->company_phone }}</span>
                </p>

                <p class="text-sm font-semibold text-gray-800 mb-2">
                    Address:
                    <span class="text-purple-700">
                        {{ \Illuminate\Support\Str::limit($charity->company_address, 50) }}
                    </span>
                </p>

                <a href="{{ $charity->website_link }}"
                    class="inline-block mt-3 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-md transition"
                    target="_blank">
                    Visit Website
                </a>

            </div>
        </div>
    @endforeach
</div>
