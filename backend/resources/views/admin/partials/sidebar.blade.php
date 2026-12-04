@php
    $menus = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Kelola Buku', 'route' => 'admin.books', 'icon' => 'book'],
        ['label' => 'Kategori', 'route' => 'admin.categories', 'icon' => 'tag'],
        ['label' => 'Pengguna', 'route' => 'admin.users', 'icon' => 'users'],
        ['label' => 'Peminjaman', 'route' => 'admin.loans', 'icon' => 'loan'],
        ['label' => 'Pengembalian', 'route' => 'admin.returns', 'icon' => 'return'],
        ['label' => 'Riwayat', 'route' => 'admin.history', 'icon' => 'history'],
        ['label' => 'Settings', 'route' => 'admin.settings', 'icon' => 'settings'],
    ];
@endphp

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full overflow-y-auto bg-primary p-4 text-white transition-transform duration-200 lg:translate-x-0">
    <div class="mb-8 flex items-center gap-3 px-1">
        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-white/15 text-white">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                <path d="M12 6.5v13" />
            </svg>
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-bold leading-tight">Perpustakaan</p>
            <p class="truncate text-xs text-white/60">Admin Panel</p>
        </div>
    </div>

    <nav class="space-y-1" aria-label="Menu admin">
        @foreach ($menus as $menu)
            @php($active = request()->routeIs($menu['route'], $menu['route'].'.*'))
            <a
                href="{{ route($menu['route']) }}"
                @class([
                    'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                    'bg-white/15 text-white shadow-sm' => $active,
                    'text-white/75 hover:bg-white/10 hover:text-white' => ! $active,
                ])
                @if ($active) aria-current="page" @endif
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    @switch($menu['icon'])
                        @case('dashboard')
                            <rect x="3" y="3" width="7" height="9" rx="1" />
                            <rect x="14" y="3" width="7" height="5" rx="1" />
                            <rect x="14" y="12" width="7" height="9" rx="1" />
                            <rect x="3" y="16" width="7" height="5" rx="1" />
                            @break
                        @case('book')
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                            @break
                        @case('tag')
                            <path d="M20.59 13.41 13.42 20.58a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82Z" />
                            <circle cx="7" cy="7" r="1" />
                            @break
                        @case('users')
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            @break
                        @case('loan')
                            <path d="M12 3v12" />
                            <path d="m7 10 5 5 5-5" />
                            <path d="M5 21h14" />
                            @break
                        @case('return')
                            <path d="M9 14 4 9l5-5" />
                            <path d="M4 9h10a6 6 0 0 1 0 12h-1" />
                            @break
                        @case('history')
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                            @break
                        @case('settings')
                            <circle cx="12" cy="12" r="3" />
                            <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.14.6.65 1.03 1.27 1.03H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                            @break
                    @endswitch
                </svg>
                <span class="truncate">{{ $menu['label'] }}</span>
            </a>
        @endforeach
    </nav>
</aside>
