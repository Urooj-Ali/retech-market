@props(['size' => 'md', 'class' => ''])

@php

    $sizes = [
        'sm' => 'h-10',    // 40px (was 32px)
        'md' => 'h-16',    // 64px (was 48px) - DEFAULT
        'lg' => 'h-24',    // 96px (was 80px)
        'xl' => 'h-32',    // 128px (was 96px)
    ];
@endphp

<a href="{{ url('/dashboard') }}" {{ $attributes->merge(['class' => 'inline-block ' . $class]) }}>
    <img
        src="{{ asset('images/logo/retech-market-logo.png') }}"
        alt="ReTech-Market Logo"
        class="{{ $sizes[$size] }} w-auto hover:scale-105 transition-transform duration-200"
    >
</a>
