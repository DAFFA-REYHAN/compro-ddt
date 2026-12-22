<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GaleriResource\Pages;
use App\Models\Galeri;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

/**
 * Foto & video halaman Galeri (/gallery).
 * File disimpan di public/uploads/galeri lewat disk "publik".
 */
class GaleriResource extends Resource
{
    protected static ?string $model = Galeri::class;

    protected static ?string $slug = 'galeri';
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?int $navigationSort = 30;
    protected static ?string $recordTitleAttribute = 'judul';

    private static function f(string $kunci): string
    {
        return __("admin.galeri.field.{$kunci}");
    }

    public static function getModelLabel(): string
    {
        return __('admin.galeri.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.galeri.model_jamak');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.galeri.navigasi');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.grup_website');
    }

    public static function opsiKategori(): array
    {
        return collect(Galeri::KATEGORI)->mapWithKeys(fn ($k) => [$k => __("admin.galeri.kategori.{$k}")])->all();
    }

    public static function form(Form $form): Form
    {
        return $form->columns(3)->schema([
            Forms\Components\Group::make([
                Forms\Components\Section::make(__('admin.galeri.seksi.media'))
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Forms\Components\FileUpload::make('file')
                            ->hiddenLabel()
                            ->disk('publik')
                            ->directory('uploads/galeri')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'video/mp4', 'video/webm', 'video/quicktime'])
                            ->maxSize(51200)
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth('1920')
                            ->imageResizeTargetHeight('1920')
                            ->imageResizeUpscale(false)
                            ->imagePreviewHeight('260')
                            ->panelLayout('integrated')
                            ->required()
                            ->helperText(__('admin.galeri.bantuan.file')),
                    ]),

                Forms\Components\Section::make(__('admin.galeri.seksi.keterangan'))
                    ->icon('heroicon-o-document-text')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('judul')->label(static::f('judul'))->required()->maxLength(150),
                        Forms\Components\TextInput::make('judul_en')->label(static::f('judul_en'))->maxLength(150),
                        Forms\Components\Textarea::make('deskripsi')->label(static::f('deskripsi'))->rows(3)->maxLength(1000),
                        Forms\Components\Textarea::make('deskripsi_en')->label(static::f('deskripsi_en'))->rows(3)->maxLength(1000),
                        Forms\Components\TextInput::make('lokasi')->label(static::f('lokasi'))->maxLength(150),
                        Forms\Components\TextInput::make('lokasi_en')->label(static::f('lokasi_en'))->maxLength(150),
                    ]),
            ])->columnSpan(['lg' => 2]),

            Forms\Components\Group::make([
                Forms\Components\Section::make(__('admin.galeri.seksi.tampil'))
                    ->icon('heroicon-o-adjustments-horizontal')
                    ->schema([
                        Forms\Components\Toggle::make('aktif')->label(static::f('aktif'))->default(true),
                        Forms\Components\Select::make('kategori')->label(static::f('kategori'))
                            ->options(fn () => static::opsiKategori())
                            ->default('pengangkutan')->required()->native(false),
                        Forms\Components\TextInput::make('tahun')->label(static::f('tahun'))
                            ->default(date('Y'))->maxLength(10),
                        Forms\Components\Placeholder::make('info')->hiddenLabel()
                            ->content(__('admin.galeri.bantuan.urutan')),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('urutan')
            ->defaultSort('urutan')
            ->columns([
                Tables\Columns\ImageColumn::make('pratinjau')->label('')
                    ->getStateUsing(fn (Galeri $r) => $r->isVideo() ? null : $r->url())
                    ->defaultImageUrl(fn (Galeri $r) => $r->isVideo()
                        ? 'data:image/svg+xml;utf8,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 48"><rect width="64" height="48" rx="6" fill="#0f172a"/><path d="M26 15l14 9-14 9z" fill="#fff"/></svg>')
                        : null)
                    ->height(48)->width(64)->extraImgAttributes(['class' => 'rounded-md object-cover']),
                Tables\Columns\TextColumn::make('judul')->label(static::f('judul'))
                    ->description(fn (Galeri $r) => $r->lokasi)
                    ->searchable()->weight('bold')->wrap(),
                Tables\Columns\TextColumn::make('kategori')->label(static::f('kategori'))
                    ->formatStateUsing(fn (string $state) => __("admin.galeri.kategori.{$state}"))
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'pengangkutan' => 'info',
                        'bongkar'      => 'success',
                        'penyimpanan'  => 'warning',
                        'pengiriman'   => 'primary',
                        default        => 'gray',
                    }),
                Tables\Columns\TextColumn::make('jenis')->label(static::f('jenis'))
                    ->state(fn (Galeri $r) => $r->isVideo() ? __('admin.galeri.video') : __('admin.galeri.foto'))
                    ->badge()->color('gray'),
                Tables\Columns\TextColumn::make('tahun')->label(static::f('tahun'))->toggleable(),
                Tables\Columns\ToggleColumn::make('aktif')->label(static::f('aktif')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')->label(static::f('kategori'))
                    ->options(fn () => static::opsiKategori()),
                Tables\Filters\TernaryFilter::make('aktif')->label(static::f('aktif')),
            ])
            ->actions([
                Tables\Actions\Action::make('lihat')
                    ->label(__('admin.galeri.aksi.lihat'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Galeri $r) => $r->url(), shouldOpenInNewTab: true),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('aktifkan')
                        ->label(__('admin.galeri.aksi.aktifkan'))->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['aktif' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('sembunyikan')
                        ->label(__('admin.galeri.aksi.sembunyikan'))->icon('heroicon-o-eye-slash')
                        ->action(fn (Collection $records) => $records->each->update(['aktif' => false]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListGaleri::route('/'),
            'create' => Pages\CreateGaleri::route('/create'),
            'edit'   => Pages\EditGaleri::route('/{record}/edit'),
        ];
    }
}
