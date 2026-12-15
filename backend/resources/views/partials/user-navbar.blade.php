@php
    $user = auth()->user();
    $notifications = $user->unreadNotifications()->latest()->limit(5)->get();
    $unreadCount = $user->unreadNotifications()->count();
    $hasUnread = $unreadCount > 0;
    $initial = mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1));
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<header class="sticky top-0 z-20 flex items-center gap-3 border-b border-border bg-card/95 px-4 py-3 backdrop-blur supports-[backdrop-filter]:bg-card/80">
    <button
        id="website-menu-toggle"
        type="button"
        class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}"
        aria-label="Buka menu"
        aria-expanded="true"
        aria-controls="website-sidebar"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>

    <div class="min-w-0">
        <p class="truncate text-sm font-semibold">@yield('title', 'Beranda')</p>
        <p class="hidden text-xs text-muted-foreground sm:block">Perpustakaan</p>
    </div>

    <div class="ml-auto flex items-center gap-2 sm:gap-3">
        <button
            id="theme-toggle"
            type="button"
            class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}"
            aria-label="Ganti tema"
        >
            <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="5" />
                <line x1="12" y1="1" x2="12" y2="3" />
                <line x1="12" y1="21" x2="12" y2="23" />
                <line x1="4.22" y1="4.22" x2="5.64" y2="5.64" />
                <line x1="18.36" y1="18.36" x2="19.78" y2="19.78" />
                <line x1="1" y1="12" x2="3" y2="12" />
                <line x1="21" y1="12" x2="23" y2="12" />
                <line x1="4.22" y1="19.78" x2="5.64" y2="18.36" />
                <line x1="18.36" y1="5.64" x2="19.78" y2="4.22" />
            </svg>
            <svg class="hidden h-5 w-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
            </svg>
        </button>

        <details class="relative" data-dropdown>
            <summary class="relative flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground [&::-webkit-details-marker]:hidden {{ $focusRing }}" aria-label="Notifikasi{{ $hasUnread ? ', '.$unreadCount.' belum dibaca' : '' }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
                @if ($hasUnread)
                    <span class="absolute -right-0.5 -top-0.5 inline-flex min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-4 text-white ring-2 ring-card">{{ $unreadCount > 9 ? '9+' : $unreadCount }}</span>
                @endif
            </summary>
            <div class="absolute right-0 mt-2 w-72 max-w-[calc(100vw-2rem)] rounded-xl border border-border bg-popover p-3 text-popover-foreground shadow-lg">
                <p class="mb-2 text-sm font-semibold">Notifikasi</p>
                @forelse ($notifications as $notification)
                    <div class="border-t border-border/60 py-2 first:border-t-0">
                        <p class="text-sm leading-snug">{{ $notification->data['message'] ?? 'Notifikasi baru.' }}</p>
                        <p class="mt-0.5 text-xs text-muted-foreground">{{ $notification->created_at->locale('id')->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="py-2 text-sm text-muted-foreground">Belum ada notifikasi.</p>
                @endforelse

                @if ($hasUnread)
                    <form method="POST" action="{{ route('notifications.read') }}" class="mt-2 border-t border-border/60 pt-2">
                        @csrf
                        <button type="submit" class="cursor-pointer text-sm font-medium text-primary hover:underline">Tandai sudah dibaca</button>
                    </form>
                @endif
            </div>
        </details>

        <details class="relative" data-dropdown>
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg p-1.5 pr-2 transition-colors hover:bg-muted [&::-webkit-details-marker]:hidden {{ $focusRing }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-foreground">{{ $initial }}</span>
                <span class="hidden max-w-32 truncate text-sm font-medium sm:block">{{ $user->username }}</span>
                <svg class="hidden h-4 w-4 text-muted-foreground sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </summary>
            <div class="absolute right-0 mt-2 w-52 rounded-xl border border-border bg-popover p-2 text-popover-foreground shadow-lg">
                <div class="border-b border-border/60 px-2 pb-2">
                    <p class="truncate text-sm font-semibold">{{ $user->username }}</p>
                    <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                </div>

                @if ($user->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="mt-1 block rounded-md px-2 py-2 text-sm transition-colors hover:bg-muted">Mode Admin</a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mt-0.5 block w-full cursor-pointer rounded-md px-2 py-2 text-left text-sm text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">Logout</button>
                </form>
            </div>
        </details>
    </div>
</header>
