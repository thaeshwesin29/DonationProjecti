@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    @php
        $authUser = Auth::user();
    @endphp

    <section class="p-6 space-y-6 max-w-4xl mx-auto">

        {{-- Campaign Details --}}
        <div class="bg-slate-700 p-6 rounded-xl shadow space-y-4 text-gray-200">
            <h2 class="text-2xl font-semibold text-white">Campaign Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-detail label="ID" :value="$data->id" />
                <x-detail label="Title" :value="$data->title" />
                <x-detail label="Category" :value="$data->category?->name ?? '-'" />
                <x-detail label="User" :value="$data->user?->name ?? '-'" />
                <x-detail label="Approved By" :value="$data->approvedBy?->name ?? '-'" />
                <x-detail label="Type" :value="ucfirst($data->type?->name ?? '-')" />
                <x-detail label="Goal Amount" :value="'$' . number_format($data->goal_amount, 2)" />
                <x-detail label="Current Amount" :value="'$' . number_format($data->current_amount, 2)" />
                <div>
                    <span class="font-semibold">Status:</span>
                    <x-status :status="$data->status->name ?? 'unknown'" />
                </div>
                <x-detail label="Created At" :value="$data->created_at->format('Y-m-d H:i')" />
                <x-detail label="Updated At" :value="$data->updated_at->format('Y-m-d H:i')" />
            </div>

            {{-- Description --}}
            @if ($data->description)
                <div class="mt-6">
                    <h3 class="text-lg font-semibold">Description</h3>
                    <p class="text-gray-300 whitespace-pre-line mt-2">{{ $data->description }}</p>
                </div>
            @endif

            {{-- Media --}}
            {{-- <div class="mt-6">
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
            </div> --}}
        </div>

        {{-- Show Remark Box and Action Buttons (Admin Only via Policy & Status is Pending) --}}
        @can('approve', $data)
            @if (strtolower($data->status->name ?? '') === 'pending')
                {{-- Remark Box --}}
                <div>
                    <label for="remark" class="block text-sm font-medium text-gray-200 mb-1">Remark</label>
                    <textarea name="remark" id="remark" rows="3"
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-600 rounded-md text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Add a remark (optional)..."></textarea>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-between items-center mt-4">
                    <a href="{{ route('campaigns.index') }}"
                       class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                        ← Back
                    </a>

                    <div class="flex space-x-4">
                        <form action="#" method="POST">
                            @csrf
                            <button type="submit"
                                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Approve
                            </button>
                        </form>

                        <form action="#" method="POST">
                            @csrf
                            <button type="submit"
                                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                                Reject
                            </button>
                        </form>
                    </div>
                </div>
            @else
                {{-- Just Back Button --}}
                <div class="flex justify-between items-center mt-4">
                    <a href="{{ route('campaigns.index') }}"
                       class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                        ← Back
                    </a>
                </div>
            @endif
        @else
            {{-- No Approve Access - Only Back Button --}}
            <div class="flex justify-between items-center mt-4">
                <a href="{{ route('campaigns.index') }}"
                   class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                    ← Back
                </a>
            </div>
        @endcan
    </section>
@endsection
