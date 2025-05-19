@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-4">
        {{-- Search Form --}}
        <div class="flex justify-end mb-4">
            @include('partials.admin.filter')
        </div>

        {{-- Campaigns Table --}}
        <div class="overflow-auto bg-slate-600 shadow rounded-xl">
            <table class="min-w-[1000px] w-full table-auto divide-y divide-slate-700 text-sm text-left text-gray-300">
                <thead class="bg-slate-800 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-3 w-10">#</th>
                        <th class="px-4 py-3 min-w-[150px]">Title</th>
                        <th class="px-4 py-3 min-w-[120px]">Category</th>
                        <th class="px-4 py-3 min-w-[100px]">Goal</th>
                        <th class="px-4 py-3 min-w-[100px]">Raised</th>
                        <th class="px-4 py-3 min-w-[100px]">Status</th>
                        <th class="px-4 py-3 min-w-[120px]">Created At</th>
                        <th class="px-4 py-3 min-w-[150px] text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse ($campaigns as $index => $campaign)
                        <tr class="hover:bg-slate-800 hover:scale-[1.01] transform transition-all duration-200 ease-in-out">
                            <td class="px-4 py-4">{{ $index + 1 }}</td>
                            <td class="px-4 py-4 font-medium text-white truncate max-w-[200px]">{{ $campaign->title }}</td>
                            <td class="px-4 py-4">{{ $campaign->category?->name ?? '-' }}</td>
                            <td class="px-4 py-4">${{ number_format($campaign->goal_amount, 2) }}</td>
                            <td class="px-4 py-4">${{ number_format($campaign->current_amount, 2) }}</td>
                            <td class="px-4 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-500 text-black',
                                        'approved' => 'bg-green-600 text-white',
                                        'active' => 'bg-blue-600 text-white',
                                        'completed' => 'bg-green-600 text-white',
                                        'rejected' => 'bg-red-600 text-white',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$campaign->status] ?? 'bg-gray-500' }}">
                                    {{ ucfirst($campaign->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-4">{{ $campaign->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-4 text-right space-x-2">
                                @can('view', $campaign)
                                    <a href="{{ route('campaigns.show', $campaign->id) }}" class="text-sm text-blue-400 hover:underline">View</a>
                                @endcan

                                @can('update', $campaign)
                                    <a href="{{ route('campaigns.edit', $campaign->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                                @endcan

                                @can('delete', $campaign)
                                    <form action="{{ route('campaigns.destroy', $campaign->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-400 hover:underline"
                                                onclick="return confirm('Are you sure you want to delete this campaign?')">
                                            Delete
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-4 text-center text-gray-400">
                                No campaigns available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
