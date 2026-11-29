@props(['label' => null, 'name', 'id' => null])

@php $inputId = $id ?? $name; @endphp

<div>
    @if($label)
        <label for="{{ $inputId }}" class="mb-1.5 block text-xs font-medium text-zinc-300">
            {{ $label }}
        </label>
    @endif

    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'type' => 'text',
            'class' => 'input',
        ]) }}
    >

    @error($name)
        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
    @enderror
</div>
