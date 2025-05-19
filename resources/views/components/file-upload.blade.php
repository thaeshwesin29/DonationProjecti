@props([
    'label' => 'Upload File',
    'id' => 'file',
    'name' => 'file',
    'accept' => '',
    'required' => false,
])


<input
    type="file"
    id="{{ $id }}"
    name="{{ $name }}"
    {{ $accept ? "accept=$accept" : '' }}
    @if($required) required @endif
    {{ $attributes->merge(['class' => 'block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100']) }}
>

<x-input-error :messages="$errors->get($name)" class="mt-1" />
