<div>
    <h2 class="text-3xl font-extrabold text-blue-800 border-b-4 border-gradient-to-r from-blue-400 to-indigo-600 pb-3 mb-10">
        Documents
    </h2>
    @if ($documents->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach ($documents as $doc)
                <article class="flex items-center gap-6 bg-blue-50 rounded-xl border border-blue-100 p-6 hover:shadow-lg hover:scale-[1.02] transition duration-300 cursor-pointer">
                    <div class="w-14 h-14 flex items-center justify-center bg-white rounded-lg text-indigo-600 text-3xl shadow group-hover:animate-pulse">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-indigo-800">{{ $doc->name }}</h3>
                        <p class="text-sm text-indigo-600">{{ $doc->description ?? 'Document' }}</p>
                    </div>
                    <a href="{{ asset('storage/' . ltrim($doc->url, '/')) }}" target="_blank"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-600 to-blue-500 text-white rounded-lg font-semibold hover:from-indigo-700 hover:to-blue-600 transition">
                        <i class="fas fa-download"></i> Download
                    </a>
                </article>
            @endforeach
        </div>
    @else
        <div class="text-center py-12 bg-blue-50 rounded-xl border border-blue-200 text-indigo-600 animate-pulse">
            <i class="fas fa-file-alt text-5xl mb-4"></i>
            <h3 class="text-xl font-semibold mb-1">No documents available</h3>
            <p>Check back later for updates</p>
        </div>
    @endif
</div>
