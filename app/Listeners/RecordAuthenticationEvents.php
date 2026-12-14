<?php

namespace App\Listeners;

use App\Models\User;
use App\Support\Audit\AuditLogger;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Events\Dispatcher;

/**
 * [Indeks KAMI 6.9–6.11] Catat login berhasil/gagal, logout, dan lockout.
 */
class RecordAuthenticationEvents
{
    public function onLogin(Login $event): void
    {
        /** @var User $user */
        $user = $event->user;
        AuditLogger::log('login_success', "Login berhasil: {$user->username}", $user, actor: $user);
    }

    public function onFailed(Failed $event): void
    {
        // Simpan identitas yang dicoba, JANGAN simpan password.
        $identifier = $event->credentials['email'] ?? $event->credentials['username'] ?? $event->credentials['login'] ?? null;
        $reason = match (true) {
            isset($event->credentials['two_factor']) => 'kode 2FA salah',
            isset($event->credentials['deactivated']) => 'akun dinonaktifkan',
            default => 'password salah / akun tidak ada',
        };

        AuditLogger::log(
            'login_failed',
            'Login gagal ('.$reason.')'.($identifier ? ": {$identifier}" : ''),
            $event->user instanceof User ? $event->user : null,
            actor: null,
        );
    }

    public function onLogout(Logout $event): void
    {
        if ($event->user instanceof User) {
            AuditLogger::log('logout', "Logout: {$event->user->username}", $event->user, actor: $event->user);
        }
    }

    public function onLockout(Lockout $event): void
    {
        $request = $event->request;
        $target = $request->input('login') ?? ($request->routeIs('tracking.*') ? 'form tracking' : 'verifikasi 2FA');

        AuditLogger::log('lockout', "Lockout 5x gagal: {$target}", actor: null);
    }

    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'onLogin',
            Failed::class => 'onFailed',
            Logout::class => 'onLogout',
            Lockout::class => 'onLockout',
        ];
    }
}
