@props(['name', 'label', 'value' => ''])

<div class="mb-4">
    <label for="{{ $name }}" class="block mb-1 font-medium text-gray-700">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->merge(['class' => 'block w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2']) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
