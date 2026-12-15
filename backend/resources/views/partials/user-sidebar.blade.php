@php
    // 'also' => route lain yang dianggap bagian dari menu ini (menu aktif tetap menyala).
    $menus = [
        ['label' => 'Beranda', 'route' => 'beranda', 'icon' => 'home'],
        ['label' => 'Katalog & Cari Buku', 'route' => 'katalog', 'icon' => 'book', 'also' => ['buku.detail']],
        ['label' => 'Pinjaman Saya', 'route' => 'dipinjam', 'icon' => 'loan'],
        ['label' => 'Riwayat Peminjaman', 'route' => 'riwayat', 'icon' => 'history'],
        ['label' => 'Profil Saya', 'route' => 'profil', 'icon' => 'user'],
        ['label' => 'Pengingat & Notifikasi', 'route' => 'beranda', 'icon' => 'bell', 'anchor' => 'pengingat', 'active' => false],
    ];

    $user = auth()->user();
    $initial = mb_strtoupper(mb_substr($user->username ?? 'U', 0, 1));
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<aside id="website-sidebar" aria-label="Sidebar pengguna" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-slate-800 bg-slate-900 p-4 text-slate-300 transition-transform duration-200 dark:bg-slate-950 lg:translate-x-0">
    {{-- Logo + tombol tutup (mobile) --}}
    <div class="mb-7 flex items-center justify-between gap-2 px-1">
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-2.5 rounded-lg p-1 {{ $focusRing }}">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                    <path d="M12 6.5v13" />
                </svg>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-base font-bold leading-tight text-white">PustakaNusa</span>
                <span class="mt-0.5 block truncate text-[10px] text-slate-400">Sistem Perpustakaan Digital</span>
            </span>
        </a>

        <button type="button" id="website-sidebar-close" aria-label="Tutup menu" class="inline-flex h-9 w-9 shrink-0 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-800 hover:text-slate-100 lg:hidden {{ $focusRing }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18" /><path d="m6 6 12 12" /></svg>
        </button>
    </div>

    <nav class="flex flex-1 flex-col" aria-label="Menu pengguna">
        <div class="space-y-1.5">
            @foreach ($menus as $menu)
                @php
                    $patterns = collect([$menu['route'], ...($menu['also'] ?? [])])
                        ->flatMap(fn ($name) => [$name, $name.'.*'])
                        ->all();
                    $active = ($menu['active'] ?? true) && request()->routeIs(...$patterns);
                    $href = route($menu['route']).(isset($menu['anchor']) ? '#'.$menu['anchor'] : '');
                @endphp
                <a
                    href="{{ $href }}"
                    @class([
                        'group relative flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors',
                        $focusRing,
                        'bg-slate-800 text-blue-300' => $active,
                        'text-slate-400 hover:bg-slate-800/70 hover:text-slate-100' => ! $active,
                    ])
                    @if ($active) aria-current="page" @endif
                >
                    @if ($active)
                        <span class="absolute inset-y-2 left-0 w-1 rounded-r-full bg-blue-500" aria-hidden="true"></span>
                    @endif

                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        @switch($menu['icon'])
                            @case('home')
                                <path d="M3 10.5 12 3l9 7.5" />
                                <path d="M5 9.5V21h14V9.5" />
                                <path d="M9.5 21v-6h5v6" />
                                @break
                            @case('book')
                                <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                                <path d="M12 6.5v13" />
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
                            @case('bell')
                                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" />
                                <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                                @break
                            @case('user')
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                                @break
                        @endswitch
                    </svg>

                    <span class="truncate">{{ $menu['label'] }}</span>

                    @if ($menu['route'] === 'dipinjam' && $activeLoanCount > 0)
                        <span class="ml-auto inline-flex min-w-5 items-center justify-center rounded-full px-1 text-[10px] font-semibold {{ $hasOverdueLoan ? 'bg-red-500 text-white' : 'bg-slate-700 text-slate-200' }}" aria-label="{{ $activeLoanCount }} pinjaman aktif">
                            {{ $activeLoanCount }}
                        </span>
                    @elseif ($menu['icon'] === 'bell' && ($hasOverdueLoan || $unreadNotificationCount > 0))
                        <span class="ml-auto h-2 w-2 rounded-full bg-red-500" aria-label="Ada pengingat atau notifikasi baru"></span>
                    @endif
                </a>
            @endforeach
        </div>

        <div class="mt-auto space-y-2 border-t border-slate-800 pt-4">
            @if ($user?->role === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-slate-400 transition-colors hover:bg-slate-800 hover:text-slate-100 {{ $focusRing }}">
                    <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="3" />
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.6 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.6a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9c.14.6.65 1.03 1.27 1.03H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
                    </svg>
                    <span class="truncate">Mode Admin</span>
                </a>
            @endif

            <div class="rounded-xl border border-slate-800 bg-slate-800/50 p-4 text-center">
                <span class="mx-auto block h-14 w-14 overflow-hidden rounded-full ring-2 ring-blue-500/25">
                    @if ($user->fotoProfilUrl())
                        <img src="{{ $user->fotoProfilUrl() }}" alt="Foto profil {{ $user->username }}" class="h-full w-full object-cover">
                    @else
                        <span class="flex h-full w-full items-center justify-center bg-blue-500/15 text-lg font-bold text-blue-300">{{ $initial }}</span>
                    @endif
                </span>
                <p class="mt-2 truncate text-sm font-semibold text-white">{{ $user->username }}</p>
                <p class="truncate text-[11px] text-slate-400">{{ $user->role === 'admin' ? 'Administrator' : 'Anggota' }} &bull; {{ $user->email }}</p>
                <span class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-slate-700/70 px-2.5 py-1 text-[11px] font-medium text-slate-200">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400" aria-hidden="true"></span>
                    {{ $user->role === 'admin' ? 'Admin Aktif' : 'Anggota Aktif' }}
                </span>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg border border-slate-800 px-3 py-2 text-sm font-medium text-slate-400 transition-colors hover:border-red-900/60 hover:bg-red-950/30 hover:text-red-300 {{ $focusRing }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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
