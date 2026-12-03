@php
    $menu = [
        ['route' => 'katalog', 'label' => 'Katalog Buku'],
        ['route' => 'dipinjam', 'label' => 'Buku Dipinjam'],
        ['route' => 'riwayat', 'label' => 'Riwayat Peminjaman'],
    ];
@endphp

<nav class="sticky top-0 z-40 flex items-center gap-4 border-b bg-background/95 px-4 py-3 backdrop-blur sm:px-6">
    <a href="{{ route('katalog') }}" wire:navigate class="flex items-center gap-2 whitespace-nowrap font-semibold">
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary text-primary-foreground">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
            </svg>
        </span>
        <span class="hidden sm:inline">Perpustakaan</span>
    </a>

    <div class="flex flex-1 items-center gap-1 overflow-x-auto">
        @foreach ($menu as $item)
            @php $active = request()->routeIs($item['route']); @endphp
            <a href="{{ route($item['route']) }}" wire:navigate
               class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'bg-primary/10 text-primary' : 'text-muted-foreground hover:bg-muted hover:text-foreground' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </div>

    @if (auth()->user()?->role === 'Admin')
        <a href="{{ route('admin.dashboard') }}" wire:navigate class="hidden whitespace-nowrap text-xs font-medium text-muted-foreground hover:text-foreground sm:inline">
            Mode Admin
        </a>
    @endif
    

    <span class="hidden text-xs text-muted-foreground md:inline">{{ auth()->user()?->username }}</span>

    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
        @csrf
        <button type="submit" class="btn-outline btn-sm">
            Logout
        </button>
    </form>
</nav>
