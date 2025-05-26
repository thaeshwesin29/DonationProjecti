@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-6 max-w-4xl mx-auto">

        <div class="bg-slate-700 p-6 rounded-xl shadow space-y-4 text-gray-200">
            <h2 class="text-2xl font-semibold text-white">Charity Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <x-detail label="ID" :value="$data->id" />
                <x-detail label="Name" :value="$data->name" />
                <x-detail label="Approved By" :value="$data->approvedBy?->name ?? '-'" />

                <div>
                    <span class="font-semibold">Status:</span>
                    <x-status :status="$data->status->name ?? 'unknown'" />
                </div>

                <x-detail label="Board Members" :value="$data->board_member" />
                <x-detail label="Established Date" :value="$data->established_date" />
                <x-detail label="Company Email" :value="$data->company_email" />
                <x-detail label="Company Phone" :value="$data->company_phone" />
                <x-detail label="Company Address" :value="$data->company_address" class="md:col-span-2" />

                <div class="md:col-span-2">
                    <span class="font-semibold">Website:</span>
                    @if($data->website_link)
                        <a href="{{ $data->website_link }}" class="text-blue-400 hover:underline" target="_blank">
                            {{ $data->website_link }}
                        </a>
                    @else
                        <span class="text-gray-400">N/A</span>
                    @endif
                </div>

                <x-detail label="Created At" :value="$data->created_at->format('Y-m-d H:i')" />
                <x-detail label="Updated At" :value="$data->updated_at->format('Y-m-d H:i')" />
            </div>

            {{-- Purpose --}}
            <div class="mt-6">
                <h3 class="text-lg font-semibold">Purpose</h3>
                <p class="text-gray-300 whitespace-pre-line mt-2">{{ $data->purpose }}</p>
            </div>
        </div>

        {{-- Media Section --}}
        @if ($data->medias->isNotEmpty())
            <div class="mt-6">
                <h3 class="text-lg font-semibold text-gray mb-4">Media</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    @foreach ($data->medias as $media)
                        @if ($media->type_id == \App\Models\Type::IMAGE)
                            {{-- Image Preview --}}
                            <div class="rounded overflow-hidden shadow">
                                <img src="{{ $media->url }}" alt="Charity Image" class="w-full h-auto rounded">
                            </div>
                        @elseif ($media->type_id == \App\Models\Type::DOCUMENT)
                            {{-- Document Preview --}}
                            <div class="p-4 bg-slate-800 rounded shadow text-white">
                                <p class="font-semibold mb-2">Document:</p>
                                <a href="{{ $media->url }}" target="_blank" class="text-blue-400 hover:underline">
                                    View Document
                                </a>
                            </div>
                        @endif
                    @endforeach

                </div>
            </div>
        @endif


        @can('approve', $data)
            <form action="{{ route('charities.handleApproval', $data->id) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                {{-- Remark Box --}}
                <div>
                    <label for="remark" class="block text-sm font-medium text-gray-200 mb-1">Remark</label>
                    <textarea name="remark" id="remark" rows="3"
                        class="w-full px-4 py-2 bg-slate-800 border border-slate-600 rounded-md text-sm text-white focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Add a remark (optional)..."></textarea>
                </div>

                {{-- Action Buttons --}}
                <div class="flex justify-between items-center">
                    <a href="{{ route('charities.index') }}"
                       class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                        ← Back
                    </a>

                    <div class="flex space-x-4">
                        <button type="submit" name="status_id" value="3"
                                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Approve
                        </button>
                        <button type="submit" name="status_id" value="4"
                                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            Reject
                        </button>
                        <button type="submit" name="status_id" value="7"
                                class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700">
                            Suspend
                        </button>
                    </div>
                </div>
            </form>
        @else
            {{-- No Approve Access - Only Back Button --}}
            <div class="flex justify-between items-center mt-4">
                <a href="{{ route('charities.index') }}"
                   class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                    ← Back
                </a>
            </div>
        @endcan

    </section>
@endsection
