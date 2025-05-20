@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6 space-y-4">
        {{-- Search / Filter --}}
        <div class="flex justify-end mb-4">
            @include('partials.admin.filter')
        </div>

        {{-- Charities Table --}}
        <x-table class="min-w-[1000px] w-full table-auto text-sm text-left text-gray-300">
            <thead class="bg-slate-800 text-gray-400">
                <tr>
                    <x-th class="w-10">#</x-th>
                    <x-th class="min-w-[150px]">Name</x-th>
                    <x-th class="min-w-[100px]">Status</x-th>
                    <x-th class="min-w-[150px]">Established</x-th>
                    <x-th class="min-w-[200px]">Email</x-th>
                    <x-th class="min-w-[150px]">Phone</x-th>
                    <x-th class="min-w-[120px]">Created At</x-th>
                    <x-th class="min-w-[150px] text-right">Actions</x-th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700">
                @forelse ($charities as $index => $charity)
                    <x-tr>
                        <x-td>{{ $index + 1 }}</x-td>
                        <x-td class="font-medium text-white truncate max-w-[200px]">{{ $charity->name }}</x-td>
                        <x-td>
                            <x-status :status="$charity->status->name" />
                        </x-td>
                        <x-td>{{ \Carbon\Carbon::parse($charity->established_date)->format('Y-m-d') }}</x-td>
                        <x-td class="truncate max-w-[250px]">{{ $charity->company_email }}</x-td>
                        <x-td class="whitespace-nowrap">{{ $charity->company_phone }}</x-td>
                        <x-td class="whitespace-nowrap">{{ $charity->created_at->format('Y-m-d') }}</x-td>
                        <x-td class="whitespace-nowrap text-right space-x-2">
                            @can('view', $charity)
                                <a href="{{ route('charities.show', $charity->id) }}" class="text-sm text-blue-400 hover:underline">View</a>
                            @endcan

                            @can('update', $charity)
                                <a href="{{ route('charities.edit', $charity->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                            @endcan

                            @can('delete', $charity)
                                <form action="{{ route('charities.destroy', $charity->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-400 hover:underline"
                                        onclick="return confirm('Are you sure you want to delete this charity?')">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </x-td>
                    </x-tr>
                @empty
                    <x-tr>
                        <x-td colspan="9" class="text-center text-gray-400">
                            No charities available.
                        </x-td>
                    </x-tr>
                @endforelse
            </tbody>
        </x-table>
    </section>
@endsection
