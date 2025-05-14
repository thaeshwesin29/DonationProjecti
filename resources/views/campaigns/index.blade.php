
@extends('layouts.admin')

@section('content')
@include('partials.admin.topBar')
<div class="bg-gray-200 flex justify-center items-center h-screen">
    @forelse ($campaigns as $campaign)
        <div class="bg-white p-4 m-2 rounded shadow-md w-1/3 text-center">
            <h2 class="text-xl font-bold">{{ $campaign->name }}</h2>
            <p class="text-gray-600">Created at: {{ $campaign->created_at }}</p>
            <a href="{{ route('categories.edit', $campaign->id) }}" class="text-blue-500">Edit</a>
            <form action="{{ route('categories.destroy', $campaign->id) }}" method="post" class="inline-block"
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
    </div>
@endsection
