<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengumumanResource\Pages;
use App\Models\Pengumuman;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Pengumuman yang tampil sebagai popup di beranda website.
 * Kalau ada beberapa yang aktif, yang tampil adalah yang tanggal mulainya paling baru.
 */
class PengumumanResource extends Resource
{
    protected static ?string $model = Pengumuman::class;

    protected static ?string $slug = 'pengumuman';
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?int $navigationSort = 10;
    protected static ?string $recordTitleAttribute = 'judul';

    private static function f(string $kunci): string
    {
        return __("admin.pengumuman.field.{$kunci}");
    }

    public static function getModelLabel(): string
    {
        return __('admin.pengumuman.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.pengumuman.model_jamak');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.pengumuman.navigasi');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.grup_website');
    }

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make([
                Forms\Components\Section::make(__('admin.pengumuman.seksi.kop'))
                    ->icon('heroicon-o-document-text')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('label')->label(static::f('label'))
                            ->default('Pemberitahuan Resmi')->required()->maxLength(60),
                        Forms\Components\TextInput::make('nomor_surat')->label(static::f('nomor_surat'))
                            ->placeholder('012/DDT/XII/2026')->maxLength(60),
                        Forms\Components\TextInput::make('judul')->label(static::f('judul'))
                            ->required()->maxLength(120),
                        Forms\Components\DatePicker::make('tanggal_surat')->label(static::f('tanggal_surat'))
                            ->default(now())->native(false),
                        Forms\Components\TextInput::make('badge')->label(static::f('badge'))
                            ->helperText(__('admin.pengumuman.bantuan.badge'))
                            ->placeholder('Efektif per 12 Desember 2026')->maxLength(80)->columnSpanFull(),
                    ]),

                Forms\Components\Section::make(__('admin.pengumuman.seksi.isi'))
                    ->icon('heroicon-o-envelope-open')
                    ->schema([
                        Forms\Components\Textarea::make('penerima')->label(static::f('penerima'))
                            ->helperText(__('admin.pengumuman.bantuan.penerima'))
                            ->default("Bapak/Ibu Mitra Kerja, Klien, dan Relasi\nPT. Dwi Damar Tirta\ndi tempat")
                            ->rows(3)->maxLength(300),
                        Forms\Components\Textarea::make('pembuka')->label(static::f('pembuka'))
                            ->helperText(__('admin.pengumuman.bantuan.format'))
                            ->rows(4)->maxLength(2000),
                    ]),

                Forms\Components\Section::make(__('admin.pengumuman.seksi.perubahan'))
                    ->icon('heroicon-o-arrows-right-left')
                    ->description(__('admin.pengumuman.bantuan.perubahan'))
                    ->schema([
                        Forms\Components\Repeater::make('perubahan')
                            ->hiddenLabel()
                            ->defaultItems(0)
                            ->columns(2)
                            ->addActionLabel(__('admin.pengumuman.aksi.tambah_perubahan'))
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                            ->collapsible()
                            ->schema([
                                Forms\Components\TextInput::make('label')->label(static::f('perubahan_label'))
                                    ->required()->maxLength(60)->columnSpanFull(),
                                Forms\Components\Textarea::make('lama')->label(static::f('lama'))->rows(2)->maxLength(300),
                                Forms\Components\Textarea::make('baru')->label(static::f('baru'))->rows(2)->required()->maxLength(300),
                            ]),
                    ]),

                Forms\Components\Section::make(__('admin.pengumuman.seksi.penutup'))
                    ->icon('heroicon-o-cursor-arrow-rays')
                    ->schema([
                        Forms\Components\Textarea::make('catatan')->label(static::f('catatan'))
                            ->helperText(__('admin.pengumuman.bantuan.format'))
                            ->rows(5)->maxLength(2000),
                        Forms\Components\TextInput::make('penanda_tangan')->label(static::f('penanda_tangan'))
                            ->default('PT. DWI DAMAR TIRTA')->maxLength(80),
                        Forms\Components\Repeater::make('tombol')->label(static::f('tombol'))
                            ->helperText(__('admin.pengumuman.bantuan.tombol'))
                            ->defaultItems(0)
                            ->maxItems(3)
                            ->columns(3)
                            ->addActionLabel(__('admin.pengumuman.aksi.tambah_tombol'))
                            ->schema([
                                Forms\Components\TextInput::make('label')->label(static::f('tombol_label'))->required()->maxLength(30),
                                Forms\Components\TextInput::make('url')->label(static::f('tombol_url'))->required()->maxLength(300)
                                    ->placeholder('tel:+627782140021 / https://...'),
                                Forms\Components\Select::make('ikon')->label(static::f('tombol_ikon'))
                                    ->options(fn () => __('admin.pengumuman.ikon'))
                                    ->default('tautan')
                                    ->native(false),
                            ]),
                    ]),
            ])->columnSpan(['lg' => 2]),

            Forms\Components\Group::make([
                Forms\Components\Section::make(__('admin.pengumuman.seksi.jadwal'))
                    ->icon('heroicon-o-calendar-days')
                    ->schema([
                        Forms\Components\Toggle::make('aktif')->label(static::f('aktif'))->default(true),
                        Forms\Components\DatePicker::make('tampil_mulai')->label(static::f('tampil_mulai'))
                            ->helperText(__('admin.pengumuman.bantuan.tampil_mulai'))->native(false),
                        Forms\Components\DatePicker::make('tampil_sampai')->label(static::f('tampil_sampai'))
                            ->helperText(__('admin.pengumuman.bantuan.tampil_sampai'))->native(false)
                            ->afterOrEqual('tampil_mulai'),
                        Forms\Components\Placeholder::make('info_tampil')->hiddenLabel()
                            ->content(__('admin.pengumuman.bantuan.cara_tampil')),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('judul')->label(static::f('judul'))
                    ->description(fn (Pengumuman $r) => collect([$r->nomor_surat, $r->badge])->filter()->implode(' · '))
                    ->searchable()->weight('bold'),
                Tables\Columns\TextColumn::make('status')->label(static::f('status'))
                    ->state(fn (Pengumuman $r) => $r->status())
                    ->formatStateUsing(fn (string $state) => __("admin.pengumuman.status.{$state}"))
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'tayang'    => 'success',
                        'terjadwal' => 'info',
                        'selesai'   => 'gray',
                        default     => 'danger',
                    }),
                Tables\Columns\TextColumn::make('tampil_mulai')->label(static::f('tampil_mulai'))
                    ->date('d M Y')->placeholder(__('admin.pengumuman.sekarang')),
                Tables\Columns\TextColumn::make('tampil_sampai')->label(static::f('tampil_sampai'))
                    ->date('d M Y')->placeholder(__('admin.pengumuman.tanpa_batas')),
                Tables\Columns\ToggleColumn::make('aktif')->label(static::f('aktif')),
                Tables\Columns\TextColumn::make('updated_at')->label(static::f('diubah'))
                    ->since()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat_website')
                    ->label(__('admin.pengumuman.aksi.lihat_website'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn () => route('home'), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPengumuman::route('/'),
            'create' => Pages\CreatePengumuman::route('/create'),
            'edit'   => Pages\EditPengumuman::route('/{record}/edit'),
        ];
    }
}
