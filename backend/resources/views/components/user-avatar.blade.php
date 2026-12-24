@props([
    'user' => null,
    'name' => null,
    'photo' => null,
    'size' => 'h-8 w-8',
    'text' => 'text-xs',
    'tone' => 'bg-blue-600',
])

@php
    $displayName = trim((string) ($name ?? $user?->username ?? 'Pengguna'));
    $words = array_values(array_filter(preg_split('/\s+/u', $displayName)));
    $initials = count($words) >= 2
        ? mb_substr($words[0], 0, 1).mb_substr($words[1], 0, 1)
        : mb_substr($words[0] ?? '?', 0, 2);
    $photoUrl = $photo ?? $user?->fotoProfilUrl();
@endphp

<span {{ $attributes->class("relative flex shrink-0 select-none items-center justify-center overflow-hidden rounded-full font-bold text-white {$size} {$text} {$tone}") }} aria-hidden="true">
    {{ mb_strtoupper($initials) }}
    @if (filled($photoUrl))
        <img src="{{ $photoUrl }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
    @endif
</span>
