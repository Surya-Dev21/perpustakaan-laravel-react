<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Peminjaman;
use App\Models\User;
use App\Notifications\NewLoanNotification;
use Illuminate\Support\Facades\Notification;

class PeminjamanObserver
{
    public function created(Peminjaman $peminjaman): void
    {
        $judul = $peminjaman->buku?->judul ?? 'buku';

        ActivityLog::create([
            'user_id' => $peminjaman->user_id,
            'description' => 'meminjam buku "'.$judul.'"',
        ]);

        Notification::send(
            User::where('role', 'admin')->get(),
            new NewLoanNotification($peminjaman),
        );
    }

    public function updated(Peminjaman $peminjaman): void
    {
        if ($peminjaman->wasChanged('tgl_pengembalian') && $peminjaman->tgl_pengembalian) {
            $judul = $peminjaman->buku?->judul ?? 'buku';

            ActivityLog::create([
                'user_id' => $peminjaman->user_id,
                'description' => 'mengembalikan buku "'.$judul.'"',
            ]);
        }
    }
}
