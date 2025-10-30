@props([
    'label' => null,
    'name' => '',
    'type' => 'text',
    'error' => null,
    'required' => false,
])

<div {{ $attributes->only('class') }}>
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-neutral-700 mb-2">
            {{ $label }}
            @if($required)
                <span class="text-accent-600">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        {{ $attributes->except('class')->merge([
            'class' => 'block w-full px-4 py-2.5 bg-white border rounded-lg text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 ' . ($error ? 'border-accent-500 focus:ring-accent-500' : 'border-neutral-300')
        ]) }}
    >

    @if($error)
        <p class="mt-1 text-sm text-accent-600">{{ $error }}</p>
    @endif
</div>
