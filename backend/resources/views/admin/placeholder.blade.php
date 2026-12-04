@extends('layouts.admin')

@section('title', $title ?? 'Halaman')

@section('content')
    <div class="rounded-xl border border-dashed border-border bg-card p-8 text-center">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-muted text-muted-foreground">
            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path d="M12 8v4" />
                <path d="M12 16h.01" />
            </svg>
        </div>
        <h1 class="mt-4 text-lg font-bold">{{ $title ?? 'Halaman' }}</h1>
        <p class="mt-1 text-sm text-muted-foreground">Halaman {{ $title ?? 'ini' }} sedang dalam pengembangan.</p>
    </div>
@endsection
