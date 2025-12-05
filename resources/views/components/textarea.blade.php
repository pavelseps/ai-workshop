@props([
    'label' => null,
    'name' => '',
    'error' => null,
    'required' => false,
    'rows' => 4,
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

    <textarea
        name="{{ $name }}"
        id="{{ $name }}"
        rows="{{ $rows }}"
        {{ $attributes->except(['class', 'rows'])->merge([
            'class' => 'block w-full px-4 py-2.5 bg-white border rounded-lg text-neutral-900 placeholder-neutral-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all duration-200 resize-y ' . ($error ? 'border-accent-500 focus:ring-accent-500' : 'border-neutral-300')
        ]) }}
    >{{ $slot }}</textarea>

    @if($error)
        <p class="mt-1 text-sm text-accent-600">{{ $error }}</p>
    @endif
</div>
