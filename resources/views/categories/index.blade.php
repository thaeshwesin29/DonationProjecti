<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-200 flex justify-center items-center h-screen">
    @forelse ($categories as $category)
        <div class="bg-white p-4 m-2 rounded shadow-md w-1/3 text-center">
            <h2 class="text-xl font-bold">{{ $category->name }}</h2>
            <p class="text-gray-600">Created at: {{ $category->created_at }}</p>
            <a href="{{ route('categories.edit', $category->id) }}" class="text-blue-500">Edit</a>
            <form action="{{ route('categories.destroy', $category->id) }}" method="post" class="inline-block"
                onsubmit="return confirm('Are you sure you want to delete this category?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-500">Delete</button>
            </form>
        </div>
    @empty
        <div class="bg-white p-4 m-2 rounded shadow-md w-1/3 text-center">
            <span>No categories available</span>
        </div>
    @endforelse
</body>

</html>