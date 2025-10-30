@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
    'type' => 'button'
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium rounded-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed';

    $variants = [
        'primary' => 'bg-primary-900 text-white hover:bg-primary-800 focus:ring-primary-500 shadow-sm hover:shadow-md',
        'secondary' => 'bg-neutral-200 text-neutral-900 hover:bg-neutral-300 focus:ring-neutral-500',
        'success' => 'bg-success-600 text-white hover:bg-success-700 focus:ring-success-500 shadow-sm',
        'danger' => 'bg-accent-600 text-white hover:bg-accent-700 focus:ring-accent-500 shadow-sm',
        'ghost' => 'text-neutral-700 hover:bg-neutral-100 focus:ring-neutral-500',
        'outline' => 'border-2 border-primary-900 text-primary-900 hover:bg-primary-50 focus:ring-primary-500',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-base',
        'lg' => 'px-6 py-3 text-lg',
    ];

    $classes = $baseClasses . ' ' . ($variants[$variant] ?? $variants['primary']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
