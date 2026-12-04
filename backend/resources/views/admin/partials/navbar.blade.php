@php
    $user = auth()->user();
    $notifications = $user->unreadNotifications()->latest()->limit(5)->get();
    $hasUnread = $notifications->isNotEmpty();
    $initial = mb_strtoupper(mb_substr($user->username ?? 'A', 0, 1));
@endphp

<header class="sticky top-0 z-20 flex items-center gap-3 border-b border-border bg-card/95 px-4 py-3 backdrop-blur supports-[backdrop-filter]:bg-card/80">
    <button
        id="menu-toggle"
        type="button"
        class="rounded-lg p-2 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground lg:hidden"
        aria-label="Buka menu"
        aria-expanded="false"
        aria-controls="sidebar"
    >
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>

    <div class="min-w-0">
        <p class="truncate text-sm font-semibold">@yield('title', 'Dashboard')</p>
        <p class="hidden text-xs text-muted-foreground sm:block">Administrasi Perpustakaan</p>
    </div>

    <div class="ml-auto flex items-center gap-2 sm:gap-3">
        <button
            id="theme-toggle"
            type="button"
            class="rounded-lg p-2 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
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
            <summary class="relative flex cursor-pointer list-none items-center rounded-lg p-2 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground [&::-webkit-details-marker]:hidden" aria-label="Notifikasi">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                    <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                </svg>
                @if ($hasUnread)
                    <span class="absolute right-1 top-1 h-2 w-2 rounded-full bg-red-500 ring-2 ring-card"></span>
                @endif
            </summary>
            <div class="absolute right-0 mt-2 w-72 rounded-xl border border-border bg-popover p-3 text-popover-foreground shadow-lg">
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
                    <form method="POST" action="{{ route('admin.notifications.read') }}" class="mt-2 border-t border-border/60 pt-2">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-primary hover:underline">Tandai sudah dibaca</button>
                    </form>
                @endif
            </div>
        </details>

        <details class="relative" data-dropdown>
            <summary class="flex cursor-pointer list-none items-center gap-2 rounded-lg p-1.5 pr-2 transition-colors hover:bg-muted [&::-webkit-details-marker]:hidden">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary text-xs font-bold text-primary-foreground">{{ $initial }}</span>
                <span class="hidden max-w-32 truncate text-sm font-medium sm:block">{{ $user->username }}</span>
                <svg class="hidden h-4 w-4 text-muted-foreground sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m6 9 6 6 6-6" />
                </svg>
            </summary>
            <div class="absolute right-0 mt-2 w-48 rounded-xl border border-border bg-popover p-2 text-popover-foreground shadow-lg">
                <div class="border-b border-border/60 px-2 pb-2">
                    <p class="truncate text-sm font-semibold">{{ $user->username }}</p>
                    <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                </div>
                <a href="{{ route('admin.settings') }}" class="mt-1 block rounded-md px-2 py-2 text-sm transition-colors hover:bg-muted">Settings</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mt-0.5 block w-full rounded-md px-2 py-2 text-left text-sm text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">Keluar</button>
                </form>
            </div>
        </details>
    </div>
</header>
