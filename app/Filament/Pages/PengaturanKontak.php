<?php

namespace App\Filament\Pages;

use App\Models\Pengaturan;
use App\Support\Kontak;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Alamat, telepon, email, dan WhatsApp kantor yang tampil di website
 * (footer, bagian kontak beranda, CTA, FAQ, dan structured data SEO).
 */
class PengaturanKontak extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-phone';
    protected static ?int $navigationSort = 20;
    protected static ?string $slug = 'pengaturan-kontak';
    protected static string $view = 'filament.pages.pengaturan-kontak';

    public ?array $data = [];

    private static function f(string $kunci): string
    {
        return __("admin.kontak.field.{$kunci}");
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.kontak.navigasi');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.grup_website');
    }

    public function getTitle(): string
    {
        return __('admin.kontak.judul');
    }

    public function getSubheading(): ?string
    {
        return __('admin.kontak.subjudul');
    }

    public function mount(): void
    {
        $this->form->fill(Kontak::data());
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->columns(3)
            ->schema([
                Forms\Components\Group::make([
                    Forms\Components\Section::make(__('admin.kontak.seksi.alamat'))
                        ->icon('heroicon-o-map-pin')
                        ->columns(2)
                        ->schema([
                            Forms\Components\Textarea::make('alamat')->label(static::f('alamat'))
                                ->required()->rows(2)->maxLength(300)->columnSpanFull(),
                            Forms\Components\Textarea::make('alamat_en')->label(static::f('alamat_en'))
                                ->helperText(__('admin.kontak.bantuan.alamat_en'))
                                ->rows(2)->maxLength(300)->columnSpanFull(),
                            Forms\Components\TextInput::make('maps_url')->label(static::f('maps_url'))
                                ->url()->required()->maxLength(300)->columnSpanFull(),
                        ]),

                    Forms\Components\Section::make(__('admin.kontak.seksi.whatsapp'))
                        ->icon('heroicon-o-chat-bubble-left-right')
                        ->description(__('admin.kontak.bantuan.whatsapp'))
                        ->schema([
                            Forms\Components\Repeater::make('whatsapp')
                                ->hiddenLabel()
                                ->minItems(1)
                                ->columns(3)
                                ->addActionLabel(__('admin.kontak.aksi.tambah_wa'))
                                ->itemLabel(fn (array $state): ?string => $state['nama'] ?? null)
                                ->collapsible()
                                ->schema([
                                    Forms\Components\TextInput::make('nama')->label(static::f('wa_nama'))->required()->maxLength(50),
                                    Forms\Components\TextInput::make('keterangan')->label(static::f('wa_keterangan'))->maxLength(50),
                                    Forms\Components\TextInput::make('nomor')->label(static::f('wa_nomor'))->tel()->required()->maxLength(30)
                                        ->placeholder('+62 811-6933-777'),
                                    Forms\Components\Textarea::make('pesan')->label(static::f('wa_pesan'))
                                        ->rows(2)->maxLength(300)->columnSpanFull(),
                                ]),
                        ]),
                ])->columnSpan(['lg' => 2]),

                Forms\Components\Group::make([
                    Forms\Components\Section::make(__('admin.kontak.seksi.telepon_email'))
                        ->icon('heroicon-o-phone')
                        ->schema([
                            Forms\Components\TextInput::make('telepon')->label(static::f('telepon'))
                                ->required()->maxLength(30)->placeholder('(0778) 2140021'),
                            Forms\Components\TextInput::make('telepon_lain')->label(static::f('telepon_lain'))
                                ->maxLength(60),
                            Forms\Components\Repeater::make('email')->label(static::f('email'))
                                ->simple(Forms\Components\TextInput::make('alamat')->email()->required()->maxLength(150))
                                ->minItems(1)
                                ->addActionLabel(__('admin.kontak.aksi.tambah_email')),
                        ]),

                    Forms\Components\Section::make(__('admin.kontak.seksi.seo'))
                        ->icon('heroicon-o-magnifying-glass')
                        ->description(__('admin.kontak.bantuan.seo'))
                        ->collapsed()
                        ->schema([
                            Forms\Components\TextInput::make('jalan')->label(static::f('jalan'))->required()->maxLength(150),
                            Forms\Components\TextInput::make('kecamatan')->label(static::f('kecamatan'))->required()->maxLength(60),
                            Forms\Components\TextInput::make('kode_pos')->label(static::f('kode_pos'))->maxLength(10),
                            Forms\Components\TextInput::make('latitude')->label(static::f('latitude'))
                                ->helperText(__('admin.kontak.bantuan.koordinat'))
                                ->required()->numeric()->minValue(-90)->maxValue(90),
                            Forms\Components\TextInput::make('longitude')->label(static::f('longitude'))
                                ->required()->numeric()->minValue(-180)->maxValue(180),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('simpan')->label(__('admin.kontak.aksi.simpan'))->submit('simpan'),
        ];
    }

    public function simpan(): void
    {
        Pengaturan::simpan('kontak', $this->form->getState());

        Notification::make()
            ->success()
            ->title(__('admin.kontak.tersimpan'))
            ->body(__('admin.umum.cache_dibersihkan'))
            ->send();
    }
}
