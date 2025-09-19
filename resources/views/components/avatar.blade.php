@props([
    'user',
    'size' => 'md', // sm, md, lg, xl
    'class' => '',
])

@php
    $sizes = [
        'sm' => ['w' => 32,  'class' => 'rounded-circle'],
        'md' => ['w' => 48,  'class' => 'rounded-circle'],
        'lg' => ['w' => 80,  'class' => 'rounded-circle'],
        'xl' => ['w' => 140, 'class' => 'rounded-circle'],
    ];
    $s = $sizes[$size] ?? $sizes['md'];
@endphp

<img
    src="{{ $user->avatar_url }}"
    width="{{ $s['w'] }}"
    height="{{ $s['w'] }}"
    class="object-fit-cover {{ $s['class'] }} {{ $class }}"
    alt="{{ $user->name }} avatar">
