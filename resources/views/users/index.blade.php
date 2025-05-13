
@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6">

        <div class="overflow-x-auto bg-slate-600 shadow rounded-xl">
            <table class="min-w-full divide-y divide-slate-700 text-sm text-left text-gray-300">
                <thead class="bg-slate-800 text-gray-400 uppercase text-xs tracking-wider">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        {{-- <th class="px-6 py-3">Status</th> --}}
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @forelse ($users as $index => $user)
                        <tr class="hover:bg-slate-800 hover:scale-[1.01] transform transition-all duration-200 ease-in-out">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-white">{{ $user->name }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4 capitalize">
                            {{ $user->roles->pluck('name')->implode(', ') }}
                        </td>
                            {{-- <td class="px-6 py-4">
                                @if ($user->is_active)
                                    <span class="inline-block px-2 py-1 text-xs font-semibold bg-green-600 text-white rounded-full">
                                        Active
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-1 text-xs font-semibold bg-red-600 text-white rounded-full">
                                        Inactive
                                    </span>
                                @endif
                            </td> --}}
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('users.edit', $user->id) }}" class="text-sm text-teal-400 hover:underline">Edit</a>
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm text-red-400 hover:underline"
                                        onclick="return confirm('Are you sure you want to delete this user?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-400">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
