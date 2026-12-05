<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->withErrors([
                'email' => 'Silakan masuk terlebih dahulu.',
            ]);
        }

        if (! $user->aktif) {
            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda sedang nonaktif.',
            ]);
        }

        if (! in_array($user->role, $roles, true)) {
            $tujuan = match ($user->role) {
                'admin' => route('admin.dashboard'),
                'verifikator' => route('verifikator.dashboard'),
                default => route('mahasiswa.dashboard'),
            };

            return redirect($tujuan)->with('info', 'Anda diarahkan kembali ke dashboard sesuai peran Anda.');
        }

        return $next($request);
    }
}