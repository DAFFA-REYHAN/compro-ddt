<?php

namespace App\Http\Controllers;

use App\Actions\SimpanPengajuanLimbah;
use App\Http\Requests\StorePengajuanLimbahRequest;
use App\Models\PengajuanLimbah;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengajuanLimbahController extends Controller
{
    public function create(): View
    {
        return view('pengajuan.create', [
            'jenisLimbah' => config('pengajuan.jenis_limbah'),
            'satuan'      => config('pengajuan.satuan'),
            'kemasan'     => config('pengajuan.kemasan'),
            'frekuensi'   => config('pengajuan.frekuensi'),
        ]);
    }

    public function store(StorePengajuanLimbahRequest $request, SimpanPengajuanLimbah $simpan): RedirectResponse
    {
        $pengajuan = $simpan->handle(
            data: $request->validated(),
            foto: $request->file('foto', []),
            ip: $request->ip(),
        );

        return redirect()
            ->route('pengajuan.terkirim')
            ->with('pengajuan_kode', $pengajuan->kode);
    }

    public function terkirim(): View|RedirectResponse
    {
        $kode = session('pengajuan_kode');

        if (! $kode) {
            return redirect()->route('pengajuan.create');
        }

        return view('pengajuan.terkirim', [
            'pengajuan' => PengajuanLimbah::with('items')->where('kode', $kode)->first(),
        ]);
    }
}
