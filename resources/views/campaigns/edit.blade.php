@php
    $authUser = Auth::user();
@endphp

@extends('layouts.admin')

@section('content')
    @include('partials.admin.topBar')

    <section class="p-6">
        <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8">
            <h2 class="text-2xl font-semibold text-slate-700 mb-6 text-center">Edit Campaign</h2>

            <form action="{{ route('campaigns.update', $data->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_form_context" value="Campaigns">


                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-slate-700">Title</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $data->title) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter campaign title" required>
                    @error('title')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Goal Amount --}}
                <div>
                    <label for="goal_amount" class="block text-sm font-medium text-slate-700">Goal Amount ($)</label>
                    <input type="number" name="goal_amount" id="goal_amount" step="0.01"
                        value="{{ old('goal_amount', $data->goal_amount) }}"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter goal amount" required>
                    @error('goal_amount')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Category (Read-only) --}}
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700">Category</label>
                    <input type="hidden" name="category_id" value="{{ old('category_id', $data->category_id) }}">
                    <input type="text"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed"
                        value="{{ old('category_id', $data->category?->name) }}"
                        readonly>
                    @error('category_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Type (Read-only) --}}
                <div>
                    <label for="type_id" class="block text-sm font-medium text-slate-700">Type</label>
                    <input type="hidden" name="type_id" value="{{ old('type_id', $data->type_id) }}">
                    <input type="text"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm bg-gray-100 cursor-not-allowed"
                        value="{{ old('type_id', ucfirst($data->type?->name)) }}"
                        readonly>
                    @error('type_id')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Description</label>
                    <textarea name="description" id="description" rows="4"
                        class="mt-1 block w-full px-4 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Enter campaign description">{{ old('description', $data->description) }}</textarea>
                    @error('description')
                        <p class="text-sm text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <div class="flex justify-end">
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Update Campaign
                    </button>
                </div>
            </form>
        </div>
    </section>
@endsection
