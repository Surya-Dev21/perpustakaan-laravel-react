<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        {{-- Chrome memakai <title> sebagai nama file saat "Save as PDF". --}}
        <title>Riwayat Transaksi - {{ $generatedAt }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700&display=swap" rel="stylesheet" />

        <style>
            :root {
                --slate-50: #f8fafc;
                --slate-100: #f1f5f9;
                --slate-200: #e2e8f0;
                --slate-400: #94a3b8;
                --slate-500: #64748b;
                --slate-700: #334155;
                --slate-800: #1e293b;
                --slate-900: #0f172a;
                --blue-600: #2563eb;
                --blue-700: #1d4ed8;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 0;
                background: var(--slate-100);
                color: var(--slate-900);
                font-family: 'Outfit', ui-sans-serif, system-ui, 'Segoe UI', Roboto, sans-serif;
                font-size: 14px;
                line-height: 1.45;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0, 0, 0, 0);
                white-space: nowrap;
                border: 0;
            }

            /* Toolbar preview: tidak ikut tercetak */
            .toolbar {
                position: sticky;
                top: 0;
                z-index: 10;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 12px 20px;
                border-bottom: 1px solid var(--slate-200);
                background: rgba(255, 255, 255, 0.96);
                backdrop-filter: blur(6px);
            }

            .toolbar-title {
                display: flex;
                align-items: center;
                gap: 10px;
                min-width: 0;
            }

            .toolbar-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 34px;
                height: 34px;
                border-radius: 9px;
                background: #eff6ff;
                color: var(--blue-600);
            }

            .toolbar-title strong {
                display: block;
                font-size: 14px;
                font-weight: 600;
            }

            .toolbar-title span.sub {
                display: block;
                font-size: 12px;
                color: var(--slate-500);
            }

            .toolbar-actions {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 8px;
            }

            .btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 6px;
                height: 38px;
                padding: 0 14px;
                border-radius: 8px;
                border: 1px solid transparent;
                font-family: inherit;
                font-size: 13px;
                font-weight: 500;
                text-decoration: none;
                cursor: pointer;
                transition: background-color 0.15s ease;
            }

            .btn:focus-visible {
                outline: none;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35);
            }

            .btn-primary {
                background: var(--blue-600);
                color: #ffffff;
            }

            .btn-primary:hover {
                background: var(--blue-700);
            }

            .btn-outline {
                border-color: var(--slate-200);
                background: #ffffff;
                color: var(--slate-700);
            }

            .btn-outline:hover {
                background: var(--slate-50);
            }

            .hint {
                width: 100%;
                margin: 0;
                font-size: 12px;
                color: var(--slate-500);
            }

            /* Lembar dokumen */
            .sheet {
                max-width: 1120px;
                margin: 24px auto;
                padding: 36px 40px;
                background: #ffffff;
                border: 1px solid var(--slate-200);
                border-radius: 12px;
            }

            .doc-head {
                display: flex;
                align-items: flex-start;
                justify-content: space-between;
                gap: 24px;
                padding-bottom: 16px;
                border-bottom: 2px solid var(--slate-900);
            }

            .brand {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .brand-mark {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                border-radius: 10px;
                background: var(--blue-600);
                color: #ffffff;
            }

            .brand-name {
                margin: 0;
                font-size: 12px;
                font-weight: 600;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: var(--slate-500);
            }

            .doc-title {
                margin: 2px 0 0;
                font-size: 22px;
                font-weight: 700;
                letter-spacing: -0.01em;
            }

            .doc-meta {
                text-align: right;
                font-size: 12px;
                color: var(--slate-500);
                white-space: nowrap;
            }

            .doc-meta p {
                margin: 0;
            }

            .doc-meta strong {
                color: var(--slate-900);
                font-weight: 600;
            }

            .summary {
                display: flex;
                flex-wrap: wrap;
                gap: 8px 24px;
                margin: 16px 0 20px;
                font-size: 12px;
                color: var(--slate-500);
            }

            .summary p {
                margin: 0;
            }

            .summary strong {
                color: var(--slate-900);
                font-weight: 600;
            }

            /* Tabel */
            table {
                width: 100%;
                border-collapse: collapse;
                font-size: 12px;
            }

            thead {
                display: table-header-group;
            }

            th {
                padding: 9px 10px;
                border: 1px solid var(--slate-200);
                background: var(--slate-50);
                color: var(--slate-500);
                font-size: 10px;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                text-align: left;
                white-space: nowrap;
            }

            td {
                padding: 8px 10px;
                border: 1px solid var(--slate-200);
                vertical-align: top;
                color: var(--slate-700);
            }

            tr {
                break-inside: avoid;
            }

            tbody tr:nth-child(even) td {
                background: #fbfdff;
            }

            .cell-strong {
                display: block;
                font-weight: 600;
                color: var(--slate-900);
            }

            .cell-muted {
                display: block;
                font-size: 11px;
                color: var(--slate-500);
            }

            .cell-mono {
                display: block;
                font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
                font-size: 10.5px;
                color: var(--slate-500);
            }

            .nowrap {
                white-space: nowrap;
            }

            .num {
                width: 34px;
                color: var(--slate-400);
                text-align: right;
            }

            .status {
                display: inline-flex;
                align-items: center;
                gap: 5px;
                padding: 2px 8px;
                border: 1px solid transparent;
                border-radius: 999px;
                font-size: 10.5px;
                font-weight: 600;
                white-space: nowrap;
            }

            .status::before {
                content: '';
                width: 5px;
                height: 5px;
                border-radius: 999px;
                background: currentColor;
            }

            .status-returned {
                border-color: #a7f3d0;
                background: #ecfdf5;
                color: #047857;
            }

            .status-overdue {
                border-color: #fecaca;
                background: #fef2f2;
                color: #b91c1c;
            }

            .status-active {
                border-color: #bfdbfe;
                background: #eff6ff;
                color: #1d4ed8;
            }

            .empty {
                padding: 40px 16px;
                text-align: center;
                color: var(--slate-500);
            }

            .doc-foot {
                display: flex;
                justify-content: space-between;
                gap: 16px;
                margin-top: 18px;
                padding-top: 10px;
                border-top: 1px solid var(--slate-200);
                font-size: 10.5px;
                color: var(--slate-500);
            }

            /* Nomor halaman otomatis (didukung Chrome/Edge terbaru). */
            @page {
                size: A4 landscape;
                margin: 12mm 12mm 16mm;

                @bottom-right {
                    content: 'Halaman ' counter(page) ' dari ' counter(pages);
                    font-family: 'Outfit', sans-serif;
                    font-size: 9px;
                    color: #64748b;
                }

                @bottom-left {
                    content: 'Riwayat Transaksi Peminjaman';
                    font-family: 'Outfit', sans-serif;
                    font-size: 9px;
                    color: #64748b;
                }
            }

            @media print {
                body {
                    background: #ffffff;
                }

                .no-print {
                    display: none !important;
                }

                .sheet {
                    max-width: none;
                    margin: 0;
                    padding: 0;
                    border: 0;
                    border-radius: 0;
                }

                .doc-title {
                    font-size: 19px;
                }

                th,
                td {
                    padding: 7px 8px;
                }
            }
        </style>
    </head>
    <body>
        {{-- Toolbar preview (tidak tercetak) --}}
        <div class="toolbar no-print">
            <div class="toolbar-title">
                <span class="toolbar-icon" aria-hidden="true">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z" />
                        <path d="M14 2v6h6" />
                    </svg>
                </span>
                <div>
                    <strong>Preview PDF — Riwayat Transaksi</strong>
                    <span class="sub">Periksa dokumen, lalu cetak atau simpan sebagai PDF.</span>
                </div>
            </div>

            <div class="toolbar-actions">
                <a href="{{ route('admin.history', array_filter(['search' => $search !== '' ? $search : null, 'status' => $status !== 'all' ? $status : null])) }}"
                   class="btn btn-outline">
                    Kembali
                </a>
                <button type="button" onclick="window.print()" class="btn btn-primary">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M6 9V2h12v7" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <path d="M6 14h12v8H6Z" />
                    </svg>
                    Cetak / Simpan PDF
                </button>
            </div>

            <p class="hint">
                Pada dialog cetak pilih tujuan <strong>Save as PDF</strong>. Nomor halaman sudah otomatis; bila tidak muncul, aktifkan opsi <em>Headers and footers</em>.
            </p>
        </div>

        {{-- Lembar dokumen --}}
        <main class="sheet">
            <header class="doc-head">
                <div class="brand">
                    <span class="brand-mark" aria-hidden="true">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 6.5c-1.7-1.3-3.9-2-6.2-2H4v13h1.8c2.3 0 4.5.7 6.2 2 1.7-1.3 3.9-2 6.2-2H20v-13h-1.8c-2.3 0-4.5.7-6.2 2Z" />
                            <path d="M12 6.5v13" />
                        </svg>
                    </span>
                    <div>
                        <p class="brand-name">Perpustakaan · Admin Panel</p>
                        <h1 class="doc-title">Riwayat Transaksi Peminjaman</h1>
                    </div>
                </div>

                <div class="doc-meta">
                    <p>Dicetak: <strong>{{ $generatedAt }}</strong></p>
                    <p>Total: <strong>{{ $rows->count() }} transaksi</strong></p>
                </div>
            </header>

            <div class="summary">
                <p>Filter status: <strong>{{ $filterStatusLabel }}</strong></p>
                <p>Pencarian: <strong>{{ $search !== '' ? $search : 'Semua data' }}</strong></p>
            </div>

            <table>
                <caption class="sr-only">Riwayat transaksi peminjaman dan pengembalian buku</caption>
                <thead>
                    <tr>
                        <th scope="col" class="num">No</th>
                        <th scope="col">Peminjam</th>
                        <th scope="col">Buku</th>
                        <th scope="col">Tanggal Pinjam</th>
                        <th scope="col">Batas Kembali</th>
                        <th scope="col">Tanggal Kembali</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            <td class="num">{{ $loop->iteration }}</td>
                            <td>
                                <span class="cell-strong">{{ $row['user_nama'] }}</span>
                                <span class="cell-muted">{{ $row['user_email'] }}</span>
                            </td>
                            <td>
                                <span class="cell-strong">{{ $row['judul'] }}</span>
                                <span class="cell-muted">{{ $row['penulis'] }} · {{ $row['kategori'] }}</span>
                                <span class="cell-mono">ISBN: {{ $row['isbn'] }}</span>
                            </td>
                            <td class="nowrap">{{ $row['tgl_peminjaman'] }}</td>
                            <td class="nowrap">{{ $row['batas_peminjaman'] }}</td>
                            <td class="nowrap">{{ $row['tgl_pengembalian'] ?? '-' }}</td>
                            <td class="nowrap">
                                <span class="status status-{{ $row['status_key'] }}">{{ $row['status_label'] }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Tidak ada transaksi yang cocok dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <footer class="doc-foot">
                <span>Dokumen dihasilkan otomatis oleh Sistem Informasi Perpustakaan.</span>
                <span>Filter: {{ $filterStatusLabel }}{{ $search !== '' ? ' · Pencarian: '.$search : '' }}</span>
            </footer>
        </main>
    </body>
</html>