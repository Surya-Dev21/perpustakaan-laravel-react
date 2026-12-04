<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');

        $query = Peminjaman::with(['user', 'buku']);

        if ($search !== '') {
            $term = '%' . $search . '%';
            $query->where(function ($q) use ($term) {
                $q->whereHas('user', function ($u) use ($term) {
                    $u->where('username', 'like', $term)->orWhere('email', 'like', $term);
                })->orWhereHas('buku', function ($b) use ($term) {
                    $b->where('judul', 'like', $term)->orWhere('isbn', 'like', $term);
                });
            });
        }

        if ($status === 'active') {
            $query->whereNull('tgl_pengembalian');
        } elseif ($status === 'returned') {
            $query->whereNotNull('tgl_pengembalian');
        }

        $loans = $query->orderByDesc('tgl_peminjaman')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.history.index', compact('loans', 'search', 'status'));
    }
}
