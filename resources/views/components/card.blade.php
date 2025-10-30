@props([
    'padding' => true,
])

@php
    $classes = 'bg-white rounded-xl shadow-md hover:shadow-lg transition-shadow duration-200 border border-neutral-200';
    if ($padding) {
        $classes .= ' p-6';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
