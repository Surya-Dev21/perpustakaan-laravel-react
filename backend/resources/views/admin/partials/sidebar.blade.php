@php
    // 'group' => 'main' (atas) atau 'bottom' (menempel di dasar sidebar).
    // 'also'  => route lain yang dianggap bagian dari menu ini (menu aktif tetap menyala).
    $menus = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'dashboard', 'group' => 'main'],
        ['label' => 'Buku', 'route' => 'admin.books', 'icon' => 'book', 'group' => 'main', 'also' => ['admin.categories']],
        ['label' => 'Pengguna', 'route' => 'admin.users', 'icon' => 'users', 'group' => 'main'],
        ['label' => 'Peminjaman', 'route' => 'admin.loans', 'icon' => 'loan', 'group' => 'main'],
        ['label' => 'Pengembalian', 'route' => 'admin.returns', 'icon' => 'return', 'group' => 'main'],
        ['label' => 'Riwayat', 'route' => 'admin.history', 'icon' => 'history', 'group' => 'main'],
        ['label' => 'Pengaturan', 'route' => 'admin.settings', 'icon' => 'settings', 'group' => 'bottom'],
    ];

    $groups = collect($menus)->groupBy('group');
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<aside id="sidebar" aria-label="Sidebar admin" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-slate-800 bg-slate-900 p-4 text-slate-300 transition-transform duration-200 dark:bg-slate-950 lg:translate-x-0">
    {{-- Logo + tombol tutup (mobile) --}}
    <div class="mb-6 flex items-center justify-between gap-2">
        <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3 rounded-lg p-1 {{ $focusRing }}">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-bold leading-tight text-white">Perpustakaan</span>
                <span class="block truncate text-xs text-slate-400">Admin Panel</span>
            </span>
        </a>

        <button type="button" id="sidebar-close" aria-label="Tutup menu" class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-800 hover:text-slate-100 lg:hidden {{ $focusRing }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
        </button>
    </div>

    <nav class="flex flex-1 flex-col" aria-label="Menu admin">
        @foreach (['main', 'bottom'] as $group)
            <div @class(['space-y-1', 'mt-auto border-t border-slate-800 pt-3' => $group === 'bottom'])>
                @if ($group === 'main')
                    <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu</p>
                @endif

                @foreach ($groups->get($group, []) as $menu)
                    @php
                        $patterns = collect([$menu['route'], ...($menu['also'] ?? [])])
                            ->flatMap(fn ($name) => [$name, $name . '.*'])
                            ->all();
                        $active = request()->routeIs(...$patterns);
                    @endphp
                    <a
                        href="{{ route($menu['route']) }}"
                        @class([
                            'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                            $focusRing,
                            'bg-blue-600 text-white' => $active,
                            'text-slate-400 hover:bg-slate-800 hover:text-slate-100' => ! $active,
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
            </div>
        @endforeach
    </nav>
</aside>