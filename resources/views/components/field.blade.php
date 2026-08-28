@props(['name', 'label', 'type' => 'text', 'required' => false])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-pink-800 dark:text-pink-200">
        {{ $label }}
        @if ($required)
            <span class="text-rose-600 dark:text-rose-400">*</span>
        @endif
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name) }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-md border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-400 dark:bg-gray-900 dark:text-pink-50 '
            . ($errors->has($name) ? 'border-rose-400 focus:border-rose-400' : 'border-pink-300 focus:border-pink-400 dark:border-pink-800')]) }}
    >

    @error($name)
        <p class="mt-1 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
    @enderror
</div>
