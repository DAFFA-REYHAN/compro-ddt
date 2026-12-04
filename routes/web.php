<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PengajuanLimbahController;
use App\Http\Controllers\Admin\GantiBahasaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::middleware('page-cache')->group(function () {
    Route::get('/', [PageController::class, 'home'])->name('home');

    // HALAMAN LAYANAN (SEO)
    Route::view('/pengelolaan-limbah-b3-batam', 'layanan.pengelolaan-limbah-b3')->name('layanan.pengelolaan');
    Route::view('/transporter-pengumpul-limbah-b3-batam', 'layanan.transporter-pengumpul')->name('layanan.transporter');
    Route::view('/pembersihan-tangki-kapal-tank-cleaning', 'layanan.tank-cleaning')->name('layanan.tank-cleaning');
    Route::view('/faq-limbah-b3', 'layanan.faq')->name('layanan.faq');

    Route::get('/kontak-kami', function () {
        return view('contact_us.contact');
    })->name('contact');

    // PENGOLAHAN
    Route::get('/fasilitas', function () {
        return view('processing.facility');
    });

    Route::get('/layanan-kami', function () {
        return view('processing.service');
    });

    // PROFIL
    Route::get('/profil/tentang-kami', function () {
        return view('profile.about');
    });
    Route::get('/profil/visi-misi', function () {
        return view('profile.vission-mission');
    });
    Route::get('/profil/struktur-organisasi', function () {
        return view('profile.organization-structure');
    });

    //DOKUMEN
    Route::get('/dokumen', function () {
        return view('document.document');
    });

    Route::get('/gallery', function () {
        return view('gallery.gallery');
    });

    Route::get('/set-locale/{locale}', function (Request $request, $locale) {
        // dd($request->all());// daftar bahasa yang diizinkan
        $allowed = ['id', 'en'];
        // dd($locale);
        if (!in_array($locale, $allowed)) {
            $locale = config('app.locale'); // misal 'id'
        }

        // simpan pilihan bahasa ke session
        $request->session()->put('locale', $locale);

        // balik ke halaman sebelumnya
        return back();
    })->name('set-locale');

    Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
});

Route::get('/set-locales/{locale}', function (Request $request, $locale) {
    $allowed = ['id', 'en'];

    if (!in_array($locale, $allowed)) {
        abort(400);
    }

    // Simpan pilihan ke session (ini yang penting)
    $request->session()->put('locale', $locale);

    // Supaya request ini langsung ikut berubah (opsional)
    App::setLocale($locale);

    return back();
})->name('set-locales'); // nama unik: 'set-locale' sudah dipakai route di atas (bentrok membuat route:cache gagal)

Route::post('/pesan', [ContactController::class, 'sendMail'])->name('message.post');

// Ganti bahasa panel admin (dipakai tombol ID | EN di topbar /admin)
Route::get('/admin/bahasa/{locale}', GantiBahasaController::class)
    ->whereIn('locale', ['id', 'en'])
    ->name('admin.bahasa');

// PENGAJUAN LIMBAH (sengaja di luar page-cache: halaman berisi token CSRF)
Route::controller(PengajuanLimbahController::class)
    ->prefix('pengajuan-limbah')
    ->name('pengajuan.')
    ->group(function () {
        Route::get('/', 'create')->name('create');
        Route::post('/', 'store')->middleware('throttle:5,10')->name('store');
        Route::get('/terkirim', 'terkirim')->name('terkirim');
    });

Route::get('/sitemap.xml', function () {
    return response()
        ->view('sitemap') // nanti kita buat view ini
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

// Route::get('/dokumen/legal', function () {
//     return view('document.lincesing-and-legal');
// });
// Route::get('/dokumen/rekomendasi', function () {
//     return view('document.recommend');
// });
// Route::get('/dokumen/kerjasama', function () {
//     return view('document.collaboration');
// });
// Route::get('/dokumen/asuransi', function () {
//     return view('document.asurance');
// });
// Route::get('/dokumen/prestasi', function () {
//     return view('document.awwards');
// });
