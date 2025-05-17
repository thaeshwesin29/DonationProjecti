@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-6 max-w-4xl mx-auto">

        <div class="bg-slate-700 p-6 rounded-xl shadow space-y-4 text-gray-200">
            <h2 class="text-2xl font-semibold text-white">Charity Details</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><span class="font-semibold">ID:</span> {{ $data->id }}</div>
                <div><span class="font-semibold">Name:</span> {{ $data->name }}</div>
                <div><span class="font-semibold">Approved By:</span> {{ $data->approvedBy?->name ?? '-' }}</div>
                <div><span class="font-semibold">Status:</span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($data->status === 'pending') bg-yellow-500 text-black
                        @elseif($data->status === 'approved') bg-green-600
                        @elseif($data->status === 'rejected') bg-red-600
                        @elseif($data->status === 'active') bg-blue-600
                        @elseif($data->status === 'unactive') bg-gray-500
                        @else bg-slate-500 @endif">
                        {{ ucfirst($data->status) }}
                    </span>
                </div>
                <div><span class="font-semibold">Board Members:</span> {{ $data->board_member }}</div>
                <div><span class="font-semibold">Established Date:</span> {{ $data->established_date }}</div>
                <div><span class="font-semibold">Company Email:</span> {{ $data->company_email }}</div>
                <div><span class="font-semibold">Company Phone:</span> {{ $data->company_phone }}</div>
                <div class="md:col-span-2"><span class="font-semibold">Company Address:</span> {{ $data->company_address }}</div>
                <div class="md:col-span-2"><span class="font-semibold">Website:</span>
                    @if($data->website_link)
                        <a href="{{ $data->website_link }}" class="text-blue-400 hover:underline" target="_blank">{{ $data->website_link }}</a>
                    @else
                        <span class="text-gray-400">N/A</span>
                    @endif
                </div>
                <div><span class="font-semibold">Created At:</span> {{ $data->created_at->format('Y-m-d H:i') }}</div>
                <div><span class="font-semibold">Updated At:</span> {{ $data->updated_at->format('Y-m-d H:i') }}</div>
            </div>

            {{-- Purpose --}}
            <div class="mt-6">
                <h3 class="text-lg font-semibold">Purpose</h3>
                <p class="text-gray-300 whitespace-pre-line mt-2">{{ $data->purpose }}</p>
            </div>
        </div>

        {{-- Action Buttons --}}
        <div class="flex justify-between items-center mt-4">
            <a href="{{ route('charities.index') }}"
               class="bg-slate-600 hover:bg-slate-700 text-white px-4 py-2 rounded transition">
                ← Back
            </a>

            @if ($data->status === 'pending')
                <div class="flex space-x-4">
                    <form action="#', $data->id) }}" method="POST">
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
