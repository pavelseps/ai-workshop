@props([
    'size' => 'md',
    'animation' => 'none',
    'delay' => '0s',
    'variant' => 'normal',
    'zilla' => false,
    'type' => 'default', // default, happy, cool, surprised, winking, chef2, rainbow-zilla
])

@php
    $sizeClasses = [
        'xs' => 'w-6 h-6',
        'sm' => 'w-8 h-8',
        'md' => 'w-12 h-12',
        'lg' => 'w-16 h-16',
        'xl' => 'w-24 h-24',
        '2xl' => 'w-32 h-32',
        '3xl' => 'w-40 h-40',
        '4xl' => 'w-48 h-48',
        'zilla' => 'w-64 h-64',
        'megazilla' => 'w-96 h-96',
    ];

    $animationClasses = [
        'none' => '',
        'float' => 'animate-float',
        'wiggle' => 'animate-wiggle',
        'spin' => 'animate-spin-slow',
        'bounce' => 'animate-bounce-in',
        'rainbow' => 'animate-rainbow',
        'wavy' => 'animate-wavy',
        'pulse-glow' => 'animate-pulse-glow',
    ];

    $variantClasses = [
        'normal' => '',
        'flip' => 'scale-x-[-1]',
        'upside-down' => 'rotate-180',
        'tilt-left' => '-rotate-12',
        'tilt-right' => 'rotate-12',
        'grayscale' => 'grayscale',
        'sepia' => 'sepia',
        'hue-shift' => 'hue-rotate-180',
        'glitch' => 'hue-rotate-90',
    ];

    $class = $sizeClasses[$zilla ? 'zilla' : $size] ?? $sizeClasses['md'];
    $animClass = $animationClasses[$animation] ?? '';
    $variantClass = $variantClasses[$variant] ?? '';

    // Determine which SVG to use based on type
    $imageMap = [
        'default' => 'logo.svg',
        'happy' => 'raccoon-happy.svg',
        'cool' => 'raccoon-cool.svg',
        'surprised' => 'raccoon-surprised.svg',
        'winking' => 'raccoon-winking.svg',
        'chef2' => 'raccoon-chef2.svg',
        'rainbow-zilla' => 'raccoonzilla-rainbow.svg',
    ];

    $imagePath = $imageMap[$type] ?? $imageMap['default'];
    $altText = $type === 'rainbow-zilla' ? 'RAINBOW RACCOONZILLA' : ($zilla ? 'RACCOONZILLA' : 'Raccoon');
@endphp

<img src="{{ asset('images/' . $imagePath) }}"
     alt="{{ $altText }}"
     class="{{ $class }} {{ $animClass }} {{ $variantClass }} {{ $attributes->get('class') }}"
     style="animation-delay: {{ $delay }};"
     {{ $attributes->except('class') }}>
