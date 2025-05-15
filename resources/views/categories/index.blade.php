@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-4">
        {{-- Search and Add Button Row --}}
        <div class="flex justify-between items-center mb-4">
            {{-- Search Form --}}
            @include('partials.admin.filter')

            {{-- Add Category Button --}}
            <a href="{{ route('categories.create') }}"
               class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                + Add Category
            </a>
        </div>

        {{-- Categories Table --}}
        <div class="overflow-x-auto bg-slate-600 shadow rounded-xl">
            <table class="min-w-full divide-y divide-slate-700 text-sm text-left text-gray-300">
                <thead class="bg-slate-800 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Created At</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse ($categories as $index => $category)
                        <tr class="hover:bg-slate-800 hover:scale-[1.01] transform transition-all duration-200 ease-in-out">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-white">{{ $category->name }}</td>
                            <td class="px-6 py-4">{{ $category->created_at->format('Y-m-d') }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('categories.edit', $category->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-400 hover:underline"
                                            onclick="return confirm('Are you sure you want to delete this category?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-400">
                                No categories available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
    
@endsection
