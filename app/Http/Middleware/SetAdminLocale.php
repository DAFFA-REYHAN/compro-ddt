<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bahasa panel admin: pilihan user (kolom users.locale) → session → bahasa default aplikasi.
 * Dipasang di middleware panel Filament, setelah StartSession.
 */
class SetAdminLocale
{
    public const BAHASA = ['id', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->user()?->locale
            ?? $request->session()->get('admin_locale')
            ?? config('app.locale');

        if (in_array($locale, self::BAHASA, true)) {
            App::setLocale($locale);
        }

        return $next($request);
    }
}
