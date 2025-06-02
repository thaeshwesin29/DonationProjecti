<div class="max-w-3xl mx-auto px-4 py-8 space-y-4">
    <h2 class="text-2xl font-bold mb-6">Donations ({{ $donationsCount ?? 0 }})</h2>
    @forelse($donations as $donation)
        <div class="flex items-start gap-4 border-b pb-4">
            @php
                $user = $donation->user;
                $image = $user?->medias
                    ? $user->medias->where('type.name', 'image')->sortByDesc('created_at')->first()
                    : null;

                $imageUrl = $image
                    ? asset('storage/' . $image->url)
                    : asset('images/avatar.avif');
            @endphp
            <img src="{{ $imageUrl }}"
                 class="w-12 h-12 rounded-full" alt="avatar">
            <div>
                <p class="font-semibold">
                    {{ $donation->user->name ?? 'Anonymous donor' }}
                    <span class="font-normal">
                        has donated
                        <span class="text-teal-600 font-medium">
                            MMK {{ number_format($donation->fundraise_amount, 2) }}
                        </span>
                    </span>
                </p>
                <p class="text-sm text-gray-500">{{ $donation->created_at->diffForHumans() }}</p>
            </div>
        </div>
    @empty
        <p>No donations yet.</p>
    @endforelse

    @if(isset($donationsCount) && $donationsCount > 5)
        <div class="mt-4 flex justify-center">
            <button
                class="px-8 py-3 bg-gray-900 text-white font-semibold rounded-lg hover:bg-gray-800 transition duration-300 transform hover:scale-105 shadow-lg">
                See more donations
                <span class="ml-2">→</span>
            </button>
        </div>
    @endif
</div>

