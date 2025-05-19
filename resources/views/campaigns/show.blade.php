@php
    $admin = Auth::check() && Auth::user()->roles->contains('name', 'Admin');
    $editor = Auth::check() && Auth::user()->roles->contains('name', 'Editor');
@endphp
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-6 max-w-4xl mx-auto">

        <div class="bg-slate-700 p-6 rounded-xl shadow space-y-4 text-gray-200">
            <h2 class="text-2xl font-semibold text-white">Campaign Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><span class="font-semibold">ID:</span> {{ $data->id }}</div>
                <div><span class="font-semibold">Title:</span> {{ $data->title }}</div>
                <div><span class="font-semibold">Category:</span> {{ $data->category?->name ?? '-' }}</div>
                <div><span class="font-semibold">User:</span> {{ $data->user?->name ?? '-' }}</div>
                <div><span class="font-semibold">Approved By:</span> {{ $data->approvedBy?->name ?? '-' }}</div>
                <div><span class="font-semibold">Type:</span> {{ ucfirst($data->type ?? '-') }}</div>
                <div><span class="font-semibold">Goal Amount:</span> ${{ number_format($data->goal_amount, 2) }}</div>
                <div><span class="font-semibold">Current Amount:</span> ${{ number_format($data->current_amount, 2) }}</div>
                <div><span class="font-semibold">Status:</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($data->status === 'pending') bg-yellow-500 text-black
                        @elseif($data->status === 'approved') bg-green-600
                        @elseif($data->status === 'rejected') bg-red-600
                        @elseif($data->status === 'completed') bg-green-600
                        @else bg-blue-600 @endif">
                        {{ ucfirst($data->status) }}
                    </span>
                </div>
                <div><span class="font-semibold">Created At:</span> {{ $data->created_at->format('Y-m-d H:i') }}</div>
                <div><span class="font-semibold">Updated At:</span> {{ $data->updated_at->format('Y-m-d H:i') }}</div>
            </div>

            {{-- Description --}}
            <div class="mt-6">
                <h3 class="text-lg font-semibold">Description</h3>
                <p class="text-gray-300 whitespace-pre-line mt-2">{{ $data->description }}</p>
            </div>

            {{-- Media Images --}}
            <div class="mt-6">
                <h3 class="text-lg font-semibold">Media</h3>
                <div class="mt-2 grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse ($data->medias as $media)
                        @if(Str::startsWith($media->mime_type, 'image/'))
                            <img src="{{ asset('storage/' . $media->path) }}"
                                 alt="Campaign Image"
                                 class="w-full h-40 object-cover rounded shadow">
                        @endif
                    @empty
                        <p class="text-gray-400 col-span-full">No media available for this campaign.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex justify-between items-center mt-4">
            {{-- Back Button --}}
            <a href="{{ route('campaigns.index') }}"
               class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                ← Back
            </a>

            {{-- Approve / Reject (Admins Only) --}}
@if ($admin && $data->status === 'pending')
    <div class="flex space-x-4">
        <form action="#" method="POST">
            @csrf
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Approve
            </button>
        </form>

        <form action="#" method="POST">
            @csrf
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Reject
            </button>
        </form>
    </div>
@endif

        </div>

    </section>
@endsection
