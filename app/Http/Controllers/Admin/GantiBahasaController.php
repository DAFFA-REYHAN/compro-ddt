<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Middleware\SetAdminLocale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Simpan pilihan bahasa panel admin ke akun user, supaya terbawa di semua perangkat.
 */
class GantiBahasaController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(in_array($locale, SetAdminLocale::BAHASA, true), 404);

        $request->user()?->forceFill(['locale' => $locale])->save();
        $request->session()->put('admin_locale', $locale);

        return redirect()->back(fallback: url('/admin'));
    }
}
