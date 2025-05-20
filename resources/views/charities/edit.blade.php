@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6">
        <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
            <h2 class="text-2xl font-semibold text-slate-700 mb-6 text-center">Update Charity</h2>

            <form action="{{ route('charities.update', $data->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $data->name) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('name')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Purpose --}}
                <div>
                    <label for="purpose" class="block text-sm font-medium text-slate-700">Purpose</label>
                    <textarea name="purpose" id="purpose" rows="4"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        required>{{ old('purpose', $data->purpose) }}</textarea>
                    @error('purpose')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Board Members --}}
                <div>
                    <label for="board_member" class="block text-sm font-medium text-slate-700">Board Members</label>
                    <input type="number" name="board_member" id="board_member" value="{{ old('board_member', $data->board_member) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('board_member')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Established Date --}}
                <div>
                    <label for="established_date" class="block text-sm font-medium text-slate-700">Established Date</label>
                    <input type="date" name="established_date" id="established_date"
                        value="{{ old('established_date', $data->established_date) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('established_date')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Website Link --}}
                <div>
                    <label for="website_link" class="block text-sm font-medium text-slate-700">Website Link</label>
                    <input type="url" name="website_link" id="website_link"
                        value="{{ old('website_link', $data->website_link) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="https://example.org">
                    @error('website_link')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Email --}}
                <div>
                    <label for="company_email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="company_email" id="company_email"
                        value="{{ old('company_email', $data->company_email) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('company_email')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Phone --}}
                <div>
                    <label for="company_phone" class="block text-sm font-medium text-slate-700">Phone</label>
                    <input type="text" name="company_phone" id="company_phone"
                        value="{{ old('company_phone', $data->company_phone) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('company_phone')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Company Address --}}
                <div>
                    <label for="company_address" class="block text-sm font-medium text-slate-700">Address</label>
                    <input type="text" name="company_address" id="company_address"
                        value="{{ old('company_address', $data->company_address) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    @error('company_address')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status --}}
                {{-- <select name="status_id" id="status_id"
                    class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                    <option value="">-- Select Status --</option>
                    @foreach ($status ?? [] as $statusItem)
                        <option value="{{ $statusItem->id }}" @selected(old('status_id', $charity->status_id) == $statusItem->id)>
                            {{ ucfirst($statusItem->name) }}
                        </option>
                    @endforeach

                </select> --}}
                {{-- Submit --}}
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Update Charity
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
