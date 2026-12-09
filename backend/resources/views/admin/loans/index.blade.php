@extends('layouts.admin')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">
    <!-- Header with Quick Summary Stats & Action Guidance -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-foreground sm:text-3xl flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h12"/><path d="M6 10h12"/></svg>
                </span>
                Kelola Peminjaman
            </h1>
            <p class="mt-1 text-sm text-muted-foreground">Pantau peminjaman aktif, perpanjang batas waktu, atau proses pengembalian buku dengan cepat.</p>
        </div>

        <!-- Metric Badges Quick View -->
        <div class="flex items-center gap-2">
            @php
                $totalActive = count($loans);
                $totalOverdue = collect($loans)->where('terlambat', true)->count();
                $totalDueSoon = collect($loans)->where('terlambat', false)->where('hari', '<=', 2)->count();
            @endphp
            <div class="flex items-center gap-2 rounded-xl border bg-card px-3.5 py-2 shadow-sm">
                <span class="flex h-2 w-2 rounded-full bg-blue-500 animate-pulse"></span>
                <span class="text-xs font-medium text-muted-foreground">Aktif: <strong class="text-foreground">{{ $totalActive }}</strong></span>
            </div>
            @if($totalOverdue > 0)
                <div class="flex items-center gap-2 rounded-xl border border-red-500/30 bg-red-500/10 px-3.5 py-2 shadow-sm text-red-600 dark:text-red-400">
                    <span class="flex h-2 w-2 rounded-full bg-red-500"></span>
                    <span class="text-xs font-medium">Terlambat: <strong>{{ $totalOverdue }}</strong></span>
                </div>
            @endif
            @if($totalDueSoon > 0)
                <div class="flex items-center gap-2 rounded-xl border border-amber-500/30 bg-amber-500/10 px-3.5 py-2 shadow-sm text-amber-600 dark:text-amber-400">
                    <span class="flex h-2 w-2 rounded-full bg-amber-500"></span>
                    <span class="text-xs font-medium">Hampir Tempo: <strong>{{ $totalDueSoon }}</strong></span>
                </div>
            @endif
        </div>
    </div>

    @include('partials.flash')

    <!-- Interactive Search & Filter Toolbar Card -->
    <div class="card p-4 shadow-sm backdrop-blur-sm bg-card/90">
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div class="relative flex-1">
                <span style="left: 0.75rem;" class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-muted-foreground">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                </span>
                <input type="text" id="loanSearch" placeholder="Cari nama peminjam, email, judul buku, atau ISBN..." aria-label="Cari peminjam, email, atau judul buku" style="padding-left: 2.5rem;" class="input pl-10 pr-4 transition-all focus:ring-2 focus:ring-primary/20">
            </div>
            <div class="flex items-center gap-2">
                <select id="statusFilter" aria-label="Filter status peminjaman" class="input text-xs sm:text-sm">
                    <option value="all">Semua Status</option>
                    <option value="overdue">Terlambat</option>
                    <option value="due-soon">Jatuh Tempo (<= 2 Hari)</option>
                    <option value="normal">Normal (> 2 Hari)</option>
                </select>
                <button type="button" id="resetFilter" class="btn btn-outline text-xs sm:text-sm h-10 px-3 hidden">Reset</button>
            </div>
        </div>
    </div>

    <!-- Main Data Card with Modern Table -->
    <div class="card overflow-hidden shadow-md border border-border/60">
        <div class="flex items-center justify-between border-b bg-muted/30 px-6 py-4">
            <div>
                <h2 class="font-semibold text-foreground flex items-center gap-2">
                    Daftar Peminjaman Aktif
                    <span class="badge bg-primary/10 text-primary font-normal" id="visibleCount">{{ count($loans) }} transaksi</span>
                </h2>
                <p class="text-xs text-muted-foreground mt-0.5">Kelola tenggat waktu dan pengembalian buku dengan sekali klik.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left border-collapse" id="loansTable">
                <thead class="bg-muted/50 text-xs uppercase tracking-wider text-muted-foreground border-b">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Peminjam</th>
                        <th class="px-6 py-3.5 font-semibold">Buku</th>
                        <th class="px-6 py-3.5 font-semibold">Tanggal Pinjam</th>
                        <th class="px-6 py-3.5 font-semibold">Batas Kembali</th>
                        <th class="px-6 py-3.5 font-semibold">Status Tempo</th>
                        <th class="px-6 py-3.5 text-right font-semibold">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border/40 bg-card">
                    @forelse ($loans as $loan)
                        @php
                            $statusType = 'normal';
                            if ($loan['terlambat']) {
                                $statusType = 'overdue';
                            } elseif ($loan['hari'] <= 2) {
                                $statusType = 'due-soon';
                            }
                        @endphp
                        <tr class="loan-row hover:bg-muted/40 transition-colors" data-status="{{ $statusType }}" data-search="{{ strtolower($loan['user_nama'] . ' ' . $loan['user_email'] . ' ' . $loan['judul'] . ' ' . $loan['isbn']) }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary/10 text-primary font-semibold text-xs">
                                        {{ strtoupper(substr($loan['user_nama'], 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-foreground">{{ $loan['user_nama'] }}</div>
                                        <div class="text-xs text-muted-foreground">{{ $loan['user_email'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-foreground line-clamp-1">{{ $loan['judul'] }}</div>
                                <div class="text-xs text-muted-foreground font-mono">ISBN: {{ $loan['isbn'] }}</div>
                            </td>
                            <td class="px-6 py-4 text-muted-foreground font-medium">
                                {{ $loan['tgl_peminjaman'] }}
                            </td>
                            <td class="px-6 py-4 text-foreground font-medium">
                                {{ $loan['batas_peminjaman'] }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($loan['terlambat'])
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-500/10 text-red-600 dark:text-red-400 border border-red-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                        Terlambat {{ abs($loan['hari']) }} hari
                                    </span>
                                @elseif ($loan['hari'] <= 2)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-500/10 text-amber-600 dark:text-amber-400 border border-amber-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        {{ $loan['hari'] == 0 ? 'Hari ini' : $loan['hari'] . ' hari lagi' }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-500/20">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        {{ $loan['hari'] }} hari lagi
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <form method="POST" action="{{ route('admin.loans.extend', $loan['id']) }}" class="inline extend-form">
                                        @csrf @method('PUT')
                                        <button type="button" onclick="confirmExtend(this)" class="btn btn-outline btn-sm h-8 px-3 text-xs gap-1.5 hover:bg-muted font-medium transition-all shadow-sm">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                                            Perpanjang
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.loans.return', $loan['id']) }}" class="inline return-form">
                                        @csrf @method('PUT')
                                        <button type="button" onclick="confirmReturn(this)" class="btn btn-primary btn-sm h-8 px-3 text-xs gap-1.5 font-medium transition-all shadow-sm">
                                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                            Kembalikan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyRow">
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center justify-center text-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-muted/60 text-muted-foreground mb-4">
                                        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h12"/><path d="M6 10h12"/></svg>
                                    </div>
                                    <h3 class="font-semibold text-foreground text-base">Tidak ada peminjaman aktif</h3>
                                    <p class="mt-1 text-sm text-muted-foreground">Semua buku telah dikembalikan atau belum ada transaksi peminjaman saat ini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    <tr id="noSearchResult" class="hidden">
                        <td colspan="6" class="px-6 py-16 text-center text-muted-foreground">
                            <div class="mx-auto flex max-w-sm flex-col items-center justify-center text-center">
                                <svg class="h-10 w-10 text-muted-foreground/50 mb-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                                <p class="font-medium text-foreground">Tidak ditemukan peminjaman yang cocok</p>
                                <p class="text-xs text-muted-foreground mt-1">Coba gunakan kata kunci pencarian lain atau ubah filter status.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modern Interactive Modal / Confirmation Overlay (Using SweetAlert2 if available or fallback custom confirm) -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmExtend(button) {
        const form = button.closest('form');
        const text = "Batas waktu peminjaman buku ini akan diperpanjang 7 hari ke depan.";
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Perpanjang Peminjaman?',
                text: text,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#22c55e',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Perpanjang',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#1B2336' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#F8FAFC' : '#0F172A',
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        } else {
            if (confirm(text)) form.submit();
        }
    }

    function confirmReturn(button) {
        const form = button.closest('form');
        const text = "Pastikan buku fisik telah diterima kembali dengan kondisi baik sebelum konfirmasi.";
        
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Proses Pengembalian?',
                text: text,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Kembalikan Buku',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#1B2336' : '#ffffff',
                color: document.documentElement.classList.contains('dark') ? '#F8FAFC' : '#0F172A',
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        } else {
            if (confirm(text)) form.submit();
        }
    }

    // Real-time interactive search and filtering
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('loanSearch');
        const statusFilter = document.getElementById('statusFilter');
        const resetFilterBtn = document.getElementById('resetFilter');
        const rows = document.querySelectorAll('.loan-row');
        const visibleCountSpan = document.getElementById('visibleCount');
        const noSearchResult = document.getElementById('noSearchResult');

        function filterRows() {
            const query = searchInput.value.toLowerCase().trim();
            const statusVal = statusFilter.value;
            let visibleCount = 0;

            rows.forEach(row => {
                const textMatch = row.getAttribute('data-search').includes(query);
                const rowStatus = row.getAttribute('data-status');
                
                let statusMatch = true;
                if (statusVal !== 'all') {
                    statusMatch = (rowStatus === statusVal);
                }

                if (textMatch && statusMatch) {
                    row.classList.remove('hidden');
                    visibleCount++;
                } else {
                    row.classList.add('hidden');
                }
            });

            visibleCountSpan.textContent = visibleCount + ' transaksi';

            if (visibleCount === 0 && rows.length > 0) {
                noSearchResult.classList.remove('hidden');
            } else {
                noSearchResult.classList.add('hidden');
            }

            if (query !== '' || statusVal !== 'all') {
                resetFilterBtn.classList.remove('hidden');
            } else {
                resetFilterBtn.classList.add('hidden');
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterRows);
        if (statusFilter) statusFilter.addEventListener('change', filterRows);
        
        if (resetFilterBtn) {
            resetFilterBtn.addEventListener('click', function() {
                searchInput.value = '';
                statusFilter.value = 'all';
                filterRows();
            });
        }
    });
</script>
@endpush
@endsection
