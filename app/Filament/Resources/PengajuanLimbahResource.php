<?php

namespace App\Filament\Resources;

use App\Enums\StatusPengajuan;
use App\Filament\Resources\PengajuanLimbahResource\Pages;
use App\Models\PengajuanLimbah;
use App\Support\PilihanLimbah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

/**
 * Semua teks memakai lang/{id,en}/admin.php supaya panel bisa dua bahasa.
 * Label didefinisikan lewat method (bukan properti statis) agar ikut bahasa aktif.
 */
class PengajuanLimbahResource extends Resource
{
    protected static ?string $model = PengajuanLimbah::class;

    protected static ?string $slug = 'pengajuan-limbah';
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'kode';

    /** Singkatan untuk label field. */
    private static function f(string $kunci): string
    {
        return __("admin.pengajuan.field.{$kunci}");
    }

    public static function getModelLabel(): string
    {
        return __('admin.pengajuan.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.pengajuan.model_jamak');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.pengajuan.navigasi');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('admin.nav.grup_operasional');
    }

    // ================================================================ Form

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make([
                static::seksiPemohon(),
                static::seksiLokasi(),
                static::seksiLimbah(),
                static::seksiLampiran(),
            ])->columnSpan(['lg' => 2]),

            Forms\Components\Group::make([
                static::seksiTindakLanjut(),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    protected static function seksiPemohon(): Forms\Components\Section
    {
        return Forms\Components\Section::make(__('admin.pengajuan.seksi.pemohon'))
            ->icon('heroicon-o-building-office-2')
            ->columns(2)
            ->schema([
                Forms\Components\TextInput::make('nama_perusahaan')->label(static::f('nama_perusahaan'))->required()->maxLength(150),
                Forms\Components\TextInput::make('nama_pic')->label(static::f('nama_pic'))->required()->maxLength(100),
                Forms\Components\TextInput::make('jabatan_pic')->label(static::f('jabatan_pic'))->maxLength(100),
                Forms\Components\TextInput::make('telepon')->label(static::f('telepon'))->tel()->required()->maxLength(30),
                Forms\Components\TextInput::make('email')->label(static::f('email'))->email()->maxLength(150)->columnSpanFull(),
            ]);
    }

    protected static function seksiLokasi(): Forms\Components\Section
    {
        return Forms\Components\Section::make(__('admin.pengajuan.seksi.lokasi'))
            ->icon('heroicon-o-map-pin')
            ->columns(2)
            ->schema([
                Forms\Components\Textarea::make('alamat_penjemputan')->label(static::f('alamat_penjemputan'))
                    ->required()->rows(2)->maxLength(500)->columnSpanFull(),
                Forms\Components\TextInput::make('kawasan')->label(static::f('kawasan'))->maxLength(100),
                Forms\Components\Select::make('frekuensi')->label(static::f('frekuensi'))
                    ->options(fn () => PilihanLimbah::frekuensi())
                    ->default('sekali')
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('tanggal_diinginkan')->label(static::f('tanggal_diinginkan'))->native(false),
            ]);
    }

    protected static function seksiLimbah(): Forms\Components\Section
    {
        return Forms\Components\Section::make(__('admin.pengajuan.seksi.limbah'))
            ->icon('heroicon-o-beaker')
            ->schema([
                Forms\Components\Repeater::make('items')
                    ->hiddenLabel()
                    ->relationship()
                    ->minItems(1)
                    ->defaultItems(1)
                    ->addActionLabel(__('admin.pengajuan.aksi.tambah_limbah'))
                    ->reorderable(false)
                    ->columns(6)
                    ->itemLabel(fn (array $state): ?string => $state['jenis_limbah'] ?? null)
                    ->schema([
                        Forms\Components\Select::make('jenis_limbah')->label(static::f('jenis_limbah'))
                            ->options(fn () => PilihanLimbah::jenisLimbah())
                            ->searchable()
                            ->required()
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('keterangan')->label(static::f('keterangan'))->maxLength(150)->columnSpan(2),
                        Forms\Components\TextInput::make('perkiraan_volume')->label(static::f('volume'))
                            ->numeric()
                            ->minValue(0.01)
                            ->required(),
                        Forms\Components\Select::make('satuan')->label(static::f('satuan'))
                            ->options(fn () => PilihanLimbah::satuan())
                            ->required(),
                        Forms\Components\Select::make('kemasan')->label(static::f('kemasan'))
                            ->options(fn () => PilihanLimbah::kemasan())
                            ->columnSpan(2),
                    ]),
            ]);
    }

    protected static function seksiLampiran(): Forms\Components\Section
    {
        return Forms\Components\Section::make(__('admin.pengajuan.seksi.lampiran'))
            ->icon('heroicon-o-photo')
            ->collapsible()
            ->schema([
                Forms\Components\FileUpload::make('foto')->label(static::f('foto'))
                    ->multiple()
                    ->image()
                    ->disk(config('pengajuan.upload.disk'))
                    ->directory(config('pengajuan.upload.directory') . '/manual')
                    ->visibility('private')
                    ->maxFiles(config('pengajuan.upload.max_files'))
                    ->maxSize(config('pengajuan.upload.max_kb'))
                    ->openable()
                    ->downloadable()
                    ->panelLayout('grid'),
                Forms\Components\Textarea::make('catatan')->label(static::f('catatan'))->rows(3)->maxLength(2000),
            ]);
    }

    protected static function seksiTindakLanjut(): Forms\Components\Section
    {
        return Forms\Components\Section::make(__('admin.pengajuan.seksi.tindak_lanjut'))
            ->icon('heroicon-o-clipboard-document-check')
            ->schema([
                Forms\Components\Placeholder::make('kode')->label(static::f('kode'))
                    ->content(fn (?PengajuanLimbah $record) => $record?->kode ?? __('admin.pengajuan.placeholder.kode_otomatis'))
                    ->hiddenOn('create'),
                Forms\Components\Select::make('status')->label(static::f('status'))
                    ->options(StatusPengajuan::class)
                    ->default(StatusPengajuan::Baru)
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('jadwal_jemput')->label(static::f('jadwal_jemput'))->native(false),
                Forms\Components\Select::make('ditangani_oleh')->label(static::f('ditangani_oleh'))
                    ->relationship('penanggungJawab', 'name')
                    ->default(fn () => auth()->id())
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('sumber')->label(static::f('sumber'))
                    ->options(fn () => static::pilihanSumber())
                    ->default('telepon')
                    ->required(),
                Forms\Components\Textarea::make('catatan_internal')->label(static::f('catatan_internal'))
                    ->helperText(__('admin.pengajuan.hint.catatan_internal'))
                    ->rows(4),
            ]);
    }

    protected static function pilihanSumber(): array
    {
        return collect(['website', 'telepon', 'wa', 'email'])
            ->mapWithKeys(fn (string $k) => [$k => __("admin.pengajuan.sumber.{$k}")])
            ->all();
    }

    // =============================================================== Table

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (PengajuanLimbah $record) => static::getUrl('view', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('kode')->label(static::f('kode'))
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('created_at')->label(static::f('masuk'))
                    ->since()
                    ->dateTimeTooltip('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_perusahaan')->label(static::f('perusahaan'))
                    ->description(fn (PengajuanLimbah $record) => $record->nama_pic)
                    ->searchable(['nama_perusahaan', 'nama_pic'])
                    ->wrap(),
                Tables\Columns\TextColumn::make('telepon')->label(static::f('telepon'))
                    ->searchable()
                    ->url(fn (PengajuanLimbah $record) => "https://wa.me/{$record->telepon_wa}", shouldOpenInNewTab: true)
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success'),
                Tables\Columns\TextColumn::make('items.jenis_limbah')->label(static::f('limbah'))
                    ->badge()
                    ->color('gray')
                    ->limitList(2)
                    ->expandableLimitedList(),
                Tables\Columns\TextColumn::make('kawasan')->label(static::f('kawasan'))
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')->label(static::f('status'))->badge()->sortable(),
                Tables\Columns\TextColumn::make('jadwal_jemput')->label(static::f('jadwal'))
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('penanggungJawab.name')->label(static::f('pic_internal'))
                    ->placeholder('-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('sumber')->label(static::f('sumber'))
                    ->formatStateUsing(fn (string $state) => __("admin.pengajuan.sumber.{$state}"))
                    ->badge()
                    ->color('gray')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label(static::f('status'))
                    ->options(StatusPengajuan::class)
                    ->multiple(),
                Tables\Filters\Filter::make('tanggal_masuk')
                    ->label(__('admin.pengajuan.filter.tanggal_masuk'))
                    ->form([
                        Forms\Components\DatePicker::make('dari')->label(static::f('dari')),
                        Forms\Components\DatePicker::make('sampai')->label(static::f('sampai')),
                    ])
                    ->query(fn (Builder $query, array $data) => $query
                        ->when($data['dari'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['sampai'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make(),
                    Tables\Actions\EditAction::make(),
                    static::aksiUbahStatus(Tables\Actions\Action::class),
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('ubah_status')
                        ->label(__('admin.pengajuan.aksi.ubah_status'))
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')->label(static::f('status'))
                                ->options(StatusPengajuan::class)
                                ->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion()
                        ->successNotificationTitle(__('admin.pengajuan.aksi.status_diubah')),
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    /**
     * Aksi "ubah status" dipakai di tabel dan di halaman detail.
     *
     * @param  class-string<\Filament\Tables\Actions\Action|\Filament\Actions\Action>  $actionClass
     */
    public static function aksiUbahStatus(string $actionClass)
    {
        return $actionClass::make('ubah_status')
            ->label(__('admin.pengajuan.aksi.ubah_status'))
            ->icon('heroicon-o-arrow-path')
            ->color('primary')
            ->fillForm(fn (PengajuanLimbah $record) => [
                'status'        => $record->status,
                'jadwal_jemput' => $record->jadwal_jemput,
            ])
            ->form([
                Forms\Components\Select::make('status')->label(static::f('status'))
                    ->options(StatusPengajuan::class)
                    ->required()
                    ->live(),
                Forms\Components\DatePicker::make('jadwal_jemput')->label(static::f('jadwal_jemput'))
                    ->native(false)
                    // State bisa berupa enum (saat form diisi dari record) atau string (setelah diubah).
                    ->required(fn (Forms\Get $get) => StatusPengajuan::tryFrom(
                        $get('status') instanceof StatusPengajuan ? $get('status')->value : (string) $get('status')
                    ) === StatusPengajuan::Dijadwalkan),
                Forms\Components\Textarea::make('catatan')->label(static::f('tambah_catatan'))->rows(2),
            ])
            ->action(function (PengajuanLimbah $record, array $data): void {
                $catatan = trim((string) ($data['catatan'] ?? ''));

                $record->update([
                    'status'           => $data['status'],
                    'jadwal_jemput'    => $data['jadwal_jemput'] ?? $record->jadwal_jemput,
                    'ditangani_oleh'   => $record->ditangani_oleh ?? auth()->id(),
                    'catatan_internal' => $catatan === ''
                        ? $record->catatan_internal
                        : trim($record->catatan_internal . "\n[" . now()->format('d/m/Y H:i') . ' ' . auth()->user()?->name . '] ' . $catatan),
                ]);
            })
            ->successNotificationTitle(__('admin.pengajuan.aksi.status_diubah'));
    }

    // ============================================================ Infolist

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Group::make([
                Infolists\Components\Section::make(__('admin.pengajuan.seksi.pemohon'))
                    ->icon('heroicon-o-building-office-2')
                    ->columns(2)
                    ->schema([
                        Infolists\Components\TextEntry::make('nama_perusahaan')->label(static::f('nama_perusahaan')),
                        Infolists\Components\TextEntry::make('nama_pic')->label(static::f('pic'))
                            ->formatStateUsing(fn (PengajuanLimbah $record) => $record->nama_pic . ($record->jabatan_pic ? " ({$record->jabatan_pic})" : '')),
                        Infolists\Components\TextEntry::make('telepon')->label(static::f('telepon'))
                            ->url(fn (PengajuanLimbah $record) => "https://wa.me/{$record->telepon_wa}", shouldOpenInNewTab: true)
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->color('success')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('email')->label(static::f('email'))
                            ->url(fn (PengajuanLimbah $record) => $record->email ? "mailto:{$record->email}" : null)
                            ->placeholder('-')
                            ->copyable(),
                    ]),

                Infolists\Components\Section::make(__('admin.pengajuan.seksi.lokasi'))
                    ->icon('heroicon-o-map-pin')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('alamat_penjemputan')->label(static::f('alamat_penjemputan'))
                            ->columnSpanFull()
                            ->url(fn (PengajuanLimbah $record) => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($record->alamat_penjemputan . ' Batam'), shouldOpenInNewTab: true),
                        Infolists\Components\TextEntry::make('kawasan')->label(static::f('kawasan'))->placeholder('-'),
                        Infolists\Components\TextEntry::make('tanggal_diinginkan')->label(static::f('tanggal_diinginkan'))
                            ->date('d M Y')->placeholder('-'),
                        Infolists\Components\TextEntry::make('frekuensi')->label(static::f('frekuensi'))
                            ->formatStateUsing(fn (string $state) => PilihanLimbah::label('frekuensi', $state)),
                    ]),

                Infolists\Components\Section::make(__('admin.pengajuan.seksi.limbah'))
                    ->icon('heroicon-o-beaker')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->columns(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('jenis_limbah')->label(static::f('jenis_limbah'))->weight('bold'),
                                Infolists\Components\TextEntry::make('perkiraan_volume')->label(static::f('volume'))
                                    ->formatStateUsing(fn ($state, $record) => rtrim(rtrim(number_format((float) $state, 2, ',', '.'), '0'), ',') . ' ' . $record->satuan_label),
                                Infolists\Components\TextEntry::make('kemasan_label')->label(static::f('kemasan'))->placeholder('-'),
                                Infolists\Components\TextEntry::make('keterangan')->label(static::f('keterangan'))->placeholder('-'),
                            ]),
                    ]),

                Infolists\Components\Section::make(__('admin.pengajuan.seksi.lampiran'))
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Infolists\Components\ImageEntry::make('foto')
                            ->hiddenLabel()
                            ->disk(config('pengajuan.upload.disk'))
                            ->visibility('private')
                            ->height(160)
                            ->limit(10)
                            ->placeholder(__('admin.pengajuan.placeholder.tanpa_foto')),
                        Infolists\Components\TextEntry::make('catatan')->label(static::f('catatan'))->placeholder('-'),
                    ]),
            ])->columnSpan(['lg' => 2]),

            Infolists\Components\Group::make([
                Infolists\Components\Section::make(__('admin.pengajuan.seksi.tindak_lanjut'))
                    ->icon('heroicon-o-clipboard-document-check')
                    ->schema([
                        Infolists\Components\TextEntry::make('kode')->label(static::f('kode'))->copyable()->weight('bold'),
                        Infolists\Components\TextEntry::make('status')->label(static::f('status'))->badge(),
                        Infolists\Components\TextEntry::make('jadwal_jemput')->label(static::f('jadwal_jemput'))
                            ->date('d M Y')
                            ->placeholder(__('admin.pengajuan.placeholder.belum_jadwal')),
                        Infolists\Components\TextEntry::make('penanggungJawab.name')->label(static::f('ditangani_oleh'))->placeholder('-'),
                        Infolists\Components\TextEntry::make('catatan_internal')->label(static::f('catatan_internal'))
                            ->placeholder('-')
                            ->formatStateUsing(fn (?string $state) => nl2br(e($state)))
                            ->html(),
                    ]),
                Infolists\Components\Section::make(__('admin.pengajuan.seksi.sistem'))
                    ->collapsed()
                    ->schema([
                        Infolists\Components\TextEntry::make('sumber')->label(static::f('sumber'))
                            ->formatStateUsing(fn (string $state) => __("admin.pengajuan.sumber.{$state}"))
                            ->badge()
                            ->color('gray'),
                        Infolists\Components\TextEntry::make('created_at')->label(static::f('masuk'))->dateTime('d M Y H:i'),
                        Infolists\Components\TextEntry::make('updated_at')->label(static::f('diperbarui'))->since(),
                        Infolists\Components\TextEntry::make('ip_address')->label(static::f('ip'))->placeholder('-'),
                    ]),
            ])->columnSpan(['lg' => 1]),
        ])->columns(3);
    }

    // =========================================================== Lainnya

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['items', 'penanggungJawab'])
            ->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['kode', 'nama_perusahaan', 'nama_pic', 'telepon'];
    }

    public static function getNavigationBadge(): ?string
    {
        $baru = PengajuanLimbah::where('status', StatusPengajuan::Baru)->count();

        return $baru > 0 ? (string) $baru : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return __('admin.pengajuan.badge_tooltip');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPengajuanLimbah::route('/'),
            'create' => Pages\CreatePengajuanLimbah::route('/create'),
            'view'   => Pages\ViewPengajuanLimbah::route('/{record}'),
            'edit'   => Pages\EditPengajuanLimbah::route('/{record}/edit'),
        ];
    }
}
