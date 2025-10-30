@props([
    'type' => 'success', // success, error, warning, info
])

@php
    $types = [
        'success' => 'bg-success-50 border-success-200 text-success-800',
        'error' => 'bg-accent-50 border-accent-200 text-accent-800',
        'warning' => 'bg-warning-50 border-warning-200 text-warning-800',
        'info' => 'bg-primary-50 border-primary-200 text-primary-800',
    ];

    $icons = [
        'success' => '✓',
        'error' => '✕',
        'warning' => '⚠',
        'info' => 'ℹ',
    ];

    $classes = 'rounded-lg border p-4 ' . ($types[$type] ?? $types['info']);
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    <div class="flex items-start gap-3">
        <span class="text-xl flex-shrink-0">{{ $icons[$type] }}</span>
        <p class="flex-1">{{ $slot }}</p>
    </div>
</div>
