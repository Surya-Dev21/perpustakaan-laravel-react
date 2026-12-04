<?php

namespace App\Notifications;

use App\Models\Peminjaman;
use Illuminate\Notifications\Notification;

class NewLoanNotification extends Notification
{
    public function __construct(public Peminjaman $peminjaman)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $username = $this->peminjaman->user?->username ?? 'Pengguna';
        $judul = $this->peminjaman->buku?->judul ?? 'buku';

        return [
            'message' => $username.' meminjam "'.$judul.'"',
        ];
    }
}
