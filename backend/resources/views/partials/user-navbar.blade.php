@php
    $user = auth()->user();
    $notifications = $user->unreadNotifications()->latest()->limit(5)->get();
    $unreadCount = $unreadNotificationCount ?? 0;
    $hasUnread = $unreadCount > 0;
    $initial = mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1));
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<header class="sticky top-0 z-20 border-b border-border bg-card/95 backdrop-blur supports-[backdrop-filter]:bg-card/80">
    <div class="flex min-h-16 items-center gap-3 px-4 py-2.5 lg:px-6">
        <div class="flex min-w-0 flex-1 items-center gap-3 md:flex-none">
            <button
                id="website-menu-toggle"
                type="button"
                class="inline-flex h-10 w-10 shrink-0 cursor-pointer items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}"
                aria-label="Buka menu"
                aria-expanded="false"
                aria-controls="website-sidebar"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="3" y1="6" x2="21" y2="6" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="18" x2="21" y2="18" />
                </svg>
            </button>

            <div class="min-w-0">
                @hasSection('navbar-heading')
                    @yield('navbar-heading')
                @else
                    <p class="truncate text-sm font-semibold">@yield('title', 'Beranda')</p>
                    <p class="hidden text-[11px] text-muted-foreground sm:block">PustakaNusa</p>
                @endif
            </div>
        </div>

        <form method="GET" action="{{ route('katalog') }}" role="search" class="mx-auto hidden w-full max-w-md flex-1 md:block lg:max-w-xl">
            <label for="navbar-search" class="sr-only">Cari buku</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m21 21-4.3-4.3" />
                </svg>
                <input
                    id="navbar-search"
                    type="search"
                    name="q"
                    value="{{ request()->routeIs('katalog') ? request('q') : '' }}"
                    placeholder="Cari judul buku, penulis, atau kategori..."
                    class="h-10 w-full rounded-lg border border-input bg-muted/50 pl-10 pr-10 text-sm text-foreground placeholder:text-muted-foreground focus-visible:border-blue-500 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500/20"
                >
                <a href="{{ route('katalog', ['tersedia' => 1]) }}" aria-label="Lihat buku yang tersedia" title="Hanya buku tersedia" class="absolute right-2 top-1/2 inline-flex h-7 w-7 -translate-y-1/2 cursor-pointer items-center justify-center rounded-md text-muted-foreground transition-colors hover:bg-card hover:text-foreground {{ $focusRing }}">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M4 5h16" />
                        <path d="M7 12h10" />
                        <path d="M10 19h4" />
                    </svg>
                </a>
            </div>
        </form>

        <div class="ml-auto flex items-center gap-0.5 sm:gap-1.5">
            <button
                id="theme-toggle"
                type="button"
                class="inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}"
                aria-label="Ganti tema"
            >
                <svg class="h-5 w-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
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
                <div class="absolute right-0 mt-2 w-80 max-w-[calc(100vw-2rem)] rounded-xl border border-border bg-popover p-3 text-popover-foreground shadow-lg">
                    <div class="mb-2 flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold">Notifikasi</p>
                        @if ($hasUnread)
                            <span class="rounded-full bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-700 dark:bg-blue-900/30 dark:text-blue-300">{{ $unreadCount }} baru</span>
                        @endif
                    </div>

                    @forelse ($notifications as $notification)
                        <div class="border-t border-border/60 py-2">
                            <p class="text-sm leading-snug">{{ $notification->data['message'] ?? 'Notifikasi baru.' }}</p>
                            <p class="mt-0.5 text-xs text-muted-foreground">{{ $notification->created_at->locale('id')->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-muted-foreground">Belum ada notifikasi.</p>
                    @endforelse

                    <div class="mt-2 flex items-center justify-between gap-2 border-t border-border/60 pt-2">
                        <a href="{{ route('beranda') }}#pengingat" class="text-sm font-medium text-blue-600 hover:underline dark:text-blue-400">Lihat pengingat</a>

                        @if ($hasUnread)
                            <form method="POST" action="{{ route('notifications.read') }}">
                                @csrf
                                <button type="submit" class="cursor-pointer text-sm font-medium text-muted-foreground hover:text-foreground">Tandai dibaca</button>
                            </form>
                        @endif
                    </div>
                </div>
            </details>

            <a href="{{ route('riwayat') }}" aria-label="Riwayat peminjaman" title="Riwayat peminjaman" class="hidden h-9 w-9 items-center justify-center rounded-lg text-muted-foreground transition-colors hover:bg-muted hover:text-foreground sm:inline-flex {{ $focusRing }}">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M6 4h12a1 1 0 0 1 1 1v15l-7-4-7 4V5a1 1 0 0 1 1-1Z" />
                </svg>
            </a>

            <a href="{{ route('katalog') }}" class="inline-flex h-10 items-center gap-1.5 rounded-lg bg-blue-600 px-2.5 text-sm font-semibold text-white transition-colors hover:bg-blue-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400 sm:px-3.5" aria-label="Pinjam buku baru">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                <span class="hidden sm:inline">Pinjam Buku Baru</span>
            </a>

            <details class="relative" data-dropdown>
                <summary class="flex cursor-pointer list-none items-center gap-1.5 rounded-lg p-1.5 transition-colors hover:bg-muted [&::-webkit-details-marker]:hidden {{ $focusRing }}" aria-label="Menu akun {{ $user->username }}">
                    @if ($user->fotoProfilUrl())
                        <img src="{{ $user->fotoProfilUrl() }}" alt="Foto profil {{ $user->username }}" class="h-9 w-9 rounded-full object-cover">
                    @else
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-600 text-sm font-bold text-white">{{ $initial }}</span>
                    @endif
                    <svg class="hidden h-4 w-4 text-muted-foreground sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6" />
                    </svg>
                </summary>
                <div class="absolute right-0 mt-2 w-56 rounded-xl border border-border bg-popover p-2 text-popover-foreground shadow-lg">
                    <div class="border-b border-border/60 px-2 pb-2">
                        <p class="truncate text-sm font-semibold">{{ $user->username }}</p>
                        <p class="truncate text-xs text-muted-foreground">{{ $user->email }}</p>
                        <span class="mt-1.5 inline-flex rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-medium text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">{{ $user->role === 'admin' ? 'Administrator' : 'Anggota Aktif' }}</span>
                    </div>

                    @if ($user->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="mt-1 block rounded-md px-2 py-2 text-sm transition-colors hover:bg-muted">Mode Admin</a>
                    @endif

                    <a href="{{ route('profil') }}" class="mt-1 block rounded-md px-2 py-2 text-sm transition-colors hover:bg-muted">Profil Saya</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="mt-0.5 block w-full cursor-pointer rounded-md px-2 py-2 text-left text-sm text-red-600 transition-colors hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">Logout</button>
                    </form>
                </div>
            </details>
        </div>
    </div>
</header>
