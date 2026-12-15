@php
    $menu = [
        ['route' => 'katalog', 'label' => 'Katalog Buku'],
        ['route' => 'dipinjam', 'label' => 'Buku Dipinjam'],
        ['route' => 'riwayat', 'label' => 'Riwayat Peminjaman'],
    ];
    $focusRing = 'focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-400';
@endphp

<nav class="sticky top-0 z-40 flex items-center gap-4 border-b bg-background/95 px-4 py-3 backdrop-blur sm:px-6">
    <a href="{{ route('katalog') }}" class="flex items-center gap-2 whitespace-nowrap font-semibold">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
            </svg>
        </span>
        <span class="hidden sm:inline">Perpustakaan</span>
    </a>

    <!-- Tombol hamburger: selalu tampil -->
    <button type="button"
            id="website-menu-toggle"
            aria-label="Buka menu"
            aria-expanded="false"
            aria-controls="website-sidebar"
            class="lg:hidden inline-flex cursor-pointer items-center justify-center rounded-lg p-2 text-muted-foreground hover:bg-muted hover:text-foreground transition-colors {{ $focusRing }}">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="3" y1="6" x2="21" y2="6" />
            <line x1="3" y1="12" x2="21" y2="12" />
            <line x1="3" y1="18" x2="21" y2="18" />
        </svg>
    </button>

    <!-- Menu horizontal: tampil di desktop, diakses lewat hamburger pada mobile -->
    <div class="hidden lg:flex flex-1 items-center gap-1 overflow-x-auto">
        @foreach ($menu as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}"
               class="flex items-center gap-1.5 whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}"
               @if ($active) aria-current="page" @endif>
                {{ $item['label'] }}
                @if ($item['route'] === 'dipinjam' && $activeLoanCount > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-full px-1 text-[10px] font-semibold {{ $hasOverdueLoan ? 'bg-red-100 text-red-700' : 'bg-primary/15 text-primary' }}">
                        {{ $activeLoanCount }}
                    </span>
                @endif
            </a>
        @endforeach
    </div>

    @if (auth()->user()?->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="hidden whitespace-nowrap text-xs font-medium text-muted-foreground hover:text-foreground sm:inline">
            Mode Admin
        </a>
    @endif

    <span class="hidden text-xs text-muted-foreground md:inline">{{ auth()->user()?->username }}</span>

    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button type="submit" class="btn-outline btn-sm cursor-pointer">
            Logout
        </button>
    </form>
</nav>

<!-- Sidebar panel mobile untuk website -->
<aside id="website-sidebar" aria-label="Menu utama" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col overflow-y-auto border-r border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-900 p-4 text-slate-900 dark:text-slate-100 transition-transform duration-200 lg:hidden">
    <div class="mb-6 flex items-center justify-between gap-2">
        <a href="{{ route('katalog') }}" class="flex items-center gap-2 {{ $focusRing }}">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                </svg>
            </span>
            <span class="min-w-0 truncate font-semibold">Perpustakaan</span>
        </a>

        <button type="button"
                id="website-sidebar-close"
                aria-label="Tutup menu"
                class="lg:hidden inline-flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition-colors hover:bg-slate-200 hover:text-slate-900 dark:hover:bg-slate-800 dark:hover:text-slate-100 {{ $focusRing }}">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18" />
                <path d="m6 6 12 12" />
            </svg>
        </button>
    </div>

    <nav class="flex flex-1 flex-col" aria-label="Menu website">
        <div class="space-y-1">
            <p class="mb-2 px-3 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Menu</p>
            @foreach ($menu as $item)
                @php $active = request()->routeIs($item['route']); @endphp
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition-colors {{ $focusRing }} {{ $active ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}"
                   @if ($active) aria-current="page" @endif>
                    {{ $item['label'] }}
                    @if ($item['route'] === 'dipinjam' && $activeLoanCount > 0)
                        <span class="inline-flex min-w-5 items-center justify-center rounded-full px-1 text-[10px] font-semibold {{ $hasOverdueLoan ? 'bg-red-100 text-red-700' : 'bg-primary/15 text-primary' }}">
                            {{ $activeLoanCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </nav>

    <div class="mt-4 border-t border-slate-200 pt-4 dark:border-slate-700">
        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-muted-foreground">Akun</p>
        <p class="mt-2 truncate px-3 text-sm font-medium">{{ auth()->user()?->username }}</p>
        @if (auth()->user()?->role === 'admin')
            <a href="{{ route('admin.dashboard') }}"
               class="mt-2 flex items-center gap-2 rounded-lg px-3 py-2.5 text-sm font-medium text-muted-foreground transition-colors hover:bg-muted hover:text-foreground {{ $focusRing }}">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" />
                    <path d="M19.4 15a1.7 1.7 0 0 0 .34 1.87l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.7 1.7 0 0 0-1.87-.34 1.7 1.7 0 0 0-1 1.55V21a2 2 0 1 1-4 0v-.09a1.7 1.7 0 0 0-1-1.55 1.7 1.7 0 0 0-1.87.34l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.7 1.7 0 0 0 .34-1.87 1.7 1.7 0 0 0-1.55-1H3a2 2 0 1 1 0-4h.09a1.7 1.7 0 0 0 1.55-1 1.7 1.7 0 0 0-.34-1.87l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.7 1.7 0 0 0 1.87.34h.09a1.7 1.7 0 0 0 1-1.55V3a2 2 0 1 1 4 0v.09a1.7 1.7 0 0 0 1 1.55 1.7 1.7 0 0 0 1.87-.34l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.7 1.7 0 0 0-.34 1.87v.09a1.7 1.7 0 0 0 1.55 1H21a2 2 0 1 1 0 4h-.09a1.7 1.7 0 0 0-1.51 1Z" />
                </svg>
                Mode Admin
            </a>
        @endif
    </div>
</aside>

<!-- Overlay untuk menutup sidebar saat diklik -->
<div id="website-overlay" class="fixed inset-0 z-45 hidden bg-black/50 lg:hidden"></div>
