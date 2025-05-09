<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-200 flex justify-center items-center h-screen">
    <form action="{{ route('categories.store') }}" method="post">
        @csrf
        <div>
            <label>Category Name</label>
            <input type="text" name="name">
            @error('name')
                <div class="text-red-200">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="border bg-blue-400 p-2 rounded-sm">Create</button>
    </form>
</body>
</html>