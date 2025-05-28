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
        </div>

        {{-- Media Section --}}
        {{-- @if ($data->medias->isNotEmpty())
            @php
                $IMAGE = \App\Models\Type::IMAGE;
                $VIDEO = \App\Models\Type::VIDEO;
            @endphp

            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray mb-4">Media</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    @foreach ($data->medias as $media)
                        @if ($media->type_id == $IMAGE)

                            <div class="rounded overflow-hidden shadow">
                                <img src="{{ $media->url }}" alt="Campaign Image" class="w-full h-auto rounded">
                            </div>
                        @elseif ($media->type_id == $VIDEO)

                            <div class="rounded overflow-hidden shadow">
                                <video controls class="w-full rounded">
                                    <source src="{{ $media->url }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        @endif
                    @endforeach

                </div>
            </div>
        @endif --}}

       {{-- Media Section --}}
            {{-- Media Section --}}
            @if ($data->medias->isNotEmpty())
                @php
                    $IMAGE = \App\Models\Type::IMAGE;
                    $VIDEO = \App\Models\Type::VIDEO;
                @endphp

                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray mb-4">Media</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($data->medias as $media)
                            @php
                                $mediaUrl = $media->url
                                    ? (Str::startsWith($media->url, 'http') ? $media->url : Storage::url($media->url))
                                    : null;
                            @endphp

                            <div class="mb-4 p-4 border rounded bg-gray-800 text-white">
                                @if ($media->type_id == $IMAGE && $mediaUrl)
                                    <img src="{{ $mediaUrl }}" alt="Image" class="w-full h-auto rounded mt-2" />
                                @elseif ($media->type_id == $VIDEO && $mediaUrl)
                                    <video controls class="w-full rounded mt-2">
                                        <source src="{{ $mediaUrl }}" type="video/mp4" />
                                        Your browser does not support the video tag.
                                    </video>
                                @else
                                    <p class="text-red-500 mt-2">No valid media to display.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        {{-- Remark Box and Action Buttons for Admin --}}
        @can('approve', $data)
            <form action="{{ route('campaigns.handleApproval', $data->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Remark Box --}}
                <div>
                    <label for="remark" class="block text-sm font-medium text-gray-200 mb-1">Remark</label>
                    <textarea name="remark" id="remark" rows="3" required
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
                        <button type="submit" name="status_id" value="3" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Approve
                        </button>
                        <button type="submit" name="status_id" value="4" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Reject
                        </button>
                        <button type="submit" name="status_id" value="7" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                            Suspend
                        </button>

                    </div>
                </div>
            </form>
        @else
            {{-- Only Back Button --}}
            <div class="flex justify-between items-center mt-4">
                <a href="{{ route('campaigns.index') }}"
                   class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                    ← Back
                </a>
            </div>
        @endcan
    </section>
@endsection
