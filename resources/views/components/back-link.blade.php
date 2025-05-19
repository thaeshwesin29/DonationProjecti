@props([
    'href',
    'text' => '← Back'
])

<a href="{{ $href }}"
    class="absolute top-5 left-5 text-indigo-800 text-lg font-semibold bg-white px-4 py-2 rounded-lg shadow-lg
           hover:bg-indigo-100 hover:scale-105 transition-all duration-300 ease-in-out z-20">
    {{ $text }}
</a>
