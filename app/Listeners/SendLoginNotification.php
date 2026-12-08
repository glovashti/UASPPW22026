<?php

namespace App\Listeners;

use App\Notifications\LoginNotification;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Session;

class SendLoginNotification
{
    public function handle(Login $event): void
    {
        $user = $event->user;
        $ip = request()->ip() ?? '127.0.0.1';

        // Flash notification untuk user & admin saat login
        Session::flash('login_notif', 'Selamat datang ' . $user->name . ' (' . $user->level . ')! Anda login dari IP ' . $ip);

        // Kirim notifikasi login
        $user->notify(new LoginNotification($user, $ip));
    }
}
