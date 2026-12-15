@php
    // 'also' => route lain yang dianggap bagian dari menu ini (menu aktif tetap menyala).
    $menus = [
        ['label' => 'Beranda', 'route' => 'beranda', 'icon' => 'home'],
        ['label' => 'Katalog Buku', 'route' => 'katalog', 'icon' => 'book', 'also' => ['buku.detail']],
        ['label' => 'Pinjaman Saya', 'route' => 'dipinjam', 'icon' => 'loan'],
        ['label' => 'Riwayat Peminjaman', 'route' => 'riwayat', 'icon' => 'history'],
    ];
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<aside id="website-sidebar" aria-label="Sidebar pengguna" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-slate-800 bg-slate-900 p-4 text-slate-300 transition-transform duration-200 dark:bg-slate-950 lg:translate-x-0">
    {{-- Logo + tombol tutup (mobile) --}}
    <div class="mb-6 flex items-center justify-between gap-2">
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-3 rounded-lg p-1 {{ $focusRing }}">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-bold leading-tight text-white">Perpustakaan</span>
                <span class="block truncate text-xs text-slate-400">Ruang Anggota</span>
            </span>
        </a>

        <button type="button" id="website-sidebar-close" aria-label="Tutup menu" class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-800 hover:text-slate-100 lg:hidden {{ $focusRing }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
        </button>
    </div>

    <nav class="flex flex-1 flex-col" aria-label="Menu pengguna">
        <div class="space-y-1">
            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Menu</p>

            @foreach ($menus as $menu)
                @php
                    $patterns = collect([$menu['route'], ...($menu['also'] ?? [])])
                        ->flatMap(fn ($name) => [$name, $name.'.*'])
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
                            @case('home')
                                <path d="M3 10.5 12 3l9 7.5" />
                                <path d="M5 9.5V21h14V9.5" />
                                <path d="M9.5 21v-6h5v6" />
                                @break
                            @case('book')
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                                @break
                            @case('loan')
                                <path d="M12 3v12" />
                                <path d="m7 10 5 5 5-5" />
                                <path d="M5 21h14" />
                                @break
                            @case('history')
                                <circle cx="12" cy="12" r="9" />
                                <path d="M12 7v5l3 2" />
                                @break
                        @endswitch
                    </svg>

                    <span class="truncate">{{ $menu['label'] }}</span>

                    @if ($menu['route'] === 'dipinjam' && $activeLoanCount > 0)
                        <span class="ml-auto inline-flex min-w-5 items-center justify-center rounded-full px-1 text-[10px] font-semibold text-white {{ $hasOverdueLoan ? 'bg-red-500' : 'bg-blue-600' }}" aria-label="{{ $activeLoanCount }} pinjaman aktif">
                            {{ $activeLoanCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="mt-auto space-y-1 border-t border-slate-800 pt-3">
            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition-colors hover:bg-slate-800 hover:text-slate-100 {{ $focusRing }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.14.6.65 1.03 1.27 1.03H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                    </svg>
                    <span class="truncate">Mode Admin</span>
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full cursor-pointer items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-red-400 transition-colors hover:bg-red-950/40 hover:text-red-300 {{ $focusRing }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <path d="m16 17 5-5-5-5" />
                        <path d="M21 12H9" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>
</aside>
