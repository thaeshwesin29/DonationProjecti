@php
    $admin = Auth::check() && Auth::user()->roles->contains('name', 'Admin');
    $editor = Auth::check() && Auth::user()->roles->contains('name', 'Editor');
@endphp
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-4">
        {{-- Search / Filter --}}
        <div class="flex justify-end mb-4">
            @include('partials.admin.filter') {{-- Optional --}}
        </div>

        {{-- Charities Table --}}
        <div class="overflow-auto bg-slate-600 shadow rounded-xl">
            <table class="min-w-[1000px] w-full table-auto divide-y divide-slate-700 text-sm text-left text-gray-300">
                <thead class="bg-slate-800 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-4 py-3 w-10">#</th>
                        <th class="px-4 py-3 min-w-[150px]">Name</th>
                        <th class="px-4 py-3 min-w-[100px]">Status</th>
                        {{-- <th class="px-4 py-3 min-w-[100px]">Board Members</th> --}}
                        <th class="px-4 py-3 min-w-[150px]">Established</th>
                        <th class="px-4 py-3 min-w-[200px]">Email</th>
                        <th class="px-4 py-3 min-w-[150px]">Phone</th>
                        <th class="px-4 py-3 min-w-[120px]">Created At</th>
                        <th class="px-4 py-3 min-w-[150px] text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse ($charities as $index => $charity)
                        <tr class="hover:bg-slate-800 hover:scale-[1.01] transform transition-all duration-200 ease-in-out">
                            <td class="px-4 py-4">{{ $index + 1 }}</td>
                            <td class="px-4 py-4 font-medium text-white truncate max-w-[200px]">{{ $charity->name }}</td>
                            <td class="px-4 py-4">
                                @php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-500 text-black',
                                        'approved' => 'bg-green-600 text-white',
                                        'active' => 'bg-blue-600 text-white',
                                        'unactive' => 'bg-gray-500 text-white',
                                        'rejected' => 'bg-red-600 text-white',
                                    ];
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$charity->status] ?? 'bg-gray-500' }}">
                                    {{ ucfirst($charity->status) }}
                                </span>
                            </td>
                            {{-- <td class="px-4 py-4">{{ $charity->board_member }}</td> --}}
                            <td class="px-4 py-4">{{ \Carbon\Carbon::parse($charity->established_date)->format('Y-m-d') }}</td>
                            <td class="px-4 py-4 truncate max-w-[250px]">{{ $charity->company_email }}</td>
                            <td class="px-4 py-4">{{ $charity->company_phone }}</td>
                            <td class="px-4 py-4">{{ $charity->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-4 text-right space-x-2">
                            {{-- View link (both Admin and Editor) --}}
                            <a href="{{ route('charities.show', $charity->id) }}" class="text-sm text-blue-400 hover:underline">View</a>

                            {{-- Edit link (both Admin and Editor) --}}
                            <a href="{{ route('charities.edit', $charity->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>

                            {{-- Delete form (Admin only) --}}
                            @if ($admin)
                                <form action="{{ route('charities.destroy', $charity->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-400 hover:underline"
                                            onclick="return confirm('Are you sure you want to delete this charity?')">
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-4 text-center text-gray-400">
                                No charities available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
