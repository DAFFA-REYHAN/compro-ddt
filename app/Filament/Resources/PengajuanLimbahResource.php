<?php

namespace App\Filament\Resources;

use App\Enums\StatusPengajuan;
use App\Filament\Resources\PengajuanLimbahResource\Pages;
use App\Models\PengajuanLimbah;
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

class PengajuanLimbahResource extends Resource
{
    protected static ?string $model = PengajuanLimbah::class;

    protected static ?string $slug = 'pengajuan-limbah';
    protected static ?string $modelLabel = 'pengajuan limbah';
    protected static ?string $pluralModelLabel = 'pengajuan limbah';
    protected static ?string $navigationLabel = 'Pengajuan Limbah';
    protected static ?string $navigationGroup = 'Operasional';
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?int $navigationSort = 1;
    protected static ?string $recordTitleAttribute = 'kode';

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
        return Forms\Components\Section::make('Data pemohon')
            ->icon('heroicon-o-building-office-2')
            ->columns(2)
            ->schema([
                Forms\Components\TextInput::make('nama_perusahaan')->required()->maxLength(150),
                Forms\Components\TextInput::make('nama_pic')->label('Nama PIC')->required()->maxLength(100),
                Forms\Components\TextInput::make('jabatan_pic')->label('Jabatan')->maxLength(100),
                Forms\Components\TextInput::make('telepon')->label('Telepon / WA')->tel()->required()->maxLength(30),
                Forms\Components\TextInput::make('email')->email()->maxLength(150)->columnSpanFull(),
            ]);
    }

    protected static function seksiLokasi(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Lokasi & jadwal')
            ->icon('heroicon-o-map-pin')
            ->columns(2)
            ->schema([
                Forms\Components\Textarea::make('alamat_penjemputan')->required()->rows(2)->maxLength(500)->columnSpanFull(),
                Forms\Components\TextInput::make('kawasan')->label('Kawasan industri')->maxLength(100),
                Forms\Components\Select::make('frekuensi')
                    ->options(config('pengajuan.frekuensi'))
                    ->default('sekali')
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('tanggal_diinginkan')->label('Tanggal diinginkan pemohon')->native(false),
            ]);
    }

    protected static function seksiLimbah(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Daftar limbah')
            ->icon('heroicon-o-beaker')
            ->schema([
                Forms\Components\Repeater::make('items')
                    ->hiddenLabel()
                    ->relationship()
                    ->minItems(1)
                    ->defaultItems(1)
                    ->addActionLabel('Tambah jenis limbah')
                    ->reorderable(false)
                    ->columns(6)
                    ->itemLabel(fn (array $state): ?string => $state['jenis_limbah'] ?? null)
                    ->schema([
                        Forms\Components\Select::make('jenis_limbah')
                            ->options(array_combine(config('pengajuan.jenis_limbah'), config('pengajuan.jenis_limbah')))
                            ->searchable()
                            ->required()
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('keterangan')->maxLength(150)->columnSpan(2),
                        Forms\Components\TextInput::make('perkiraan_volume')
                            ->label('Volume')
                            ->numeric()
                            ->minValue(0.01)
                            ->required(),
                        Forms\Components\Select::make('satuan')->options(config('pengajuan.satuan'))->required(),
                        Forms\Components\Select::make('kemasan')->options(config('pengajuan.kemasan'))->columnSpan(2),
                    ]),
            ]);
    }

    protected static function seksiLampiran(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Foto & catatan pemohon')
            ->icon('heroicon-o-photo')
            ->collapsible()
            ->schema([
                Forms\Components\FileUpload::make('foto')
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
                Forms\Components\Textarea::make('catatan')->label('Catatan pemohon')->rows(3)->maxLength(2000),
            ]);
    }

    protected static function seksiTindakLanjut(): Forms\Components\Section
    {
        return Forms\Components\Section::make('Tindak lanjut')
            ->icon('heroicon-o-clipboard-document-check')
            ->schema([
                Forms\Components\Placeholder::make('kode')
                    ->content(fn (?PengajuanLimbah $record) => $record?->kode ?? 'Dibuat otomatis')
                    ->hiddenOn('create'),
                Forms\Components\Select::make('status')
                    ->options(StatusPengajuan::class)
                    ->default(StatusPengajuan::Baru)
                    ->required()
                    ->native(false),
                Forms\Components\DatePicker::make('jadwal_jemput')->label('Jadwal penjemputan')->native(false),
                Forms\Components\Select::make('ditangani_oleh')
                    ->label('Ditangani oleh')
                    ->relationship('penanggungJawab', 'name')
                    ->default(fn () => auth()->id())
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('sumber')
                    ->options([
                        'website' => 'Form website',
                        'telepon' => 'Telepon',
                        'wa'      => 'WhatsApp',
                        'email'   => 'Email',
                    ])
                    ->default('telepon')
                    ->required(),
                Forms\Components\Textarea::make('catatan_internal')
                    ->label('Catatan internal')
                    ->helperText('Tidak terlihat oleh pemohon.')
                    ->rows(4),
            ]);
    }

    // =============================================================== Table

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->recordUrl(fn (PengajuanLimbah $record) => static::getUrl('view', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->searchable()
                    ->copyable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Masuk')
                    ->since()
                    ->dateTimeTooltip('d M Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_perusahaan')
                    ->label('Perusahaan')
                    ->description(fn (PengajuanLimbah $record) => $record->nama_pic)
                    ->searchable(['nama_perusahaan', 'nama_pic'])
                    ->wrap(),
                Tables\Columns\TextColumn::make('telepon')
                    ->label('Telepon/WA')
                    ->searchable()
                    ->url(fn (PengajuanLimbah $record) => "https://wa.me/{$record->telepon_wa}", shouldOpenInNewTab: true)
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success'),
                Tables\Columns\TextColumn::make('items.jenis_limbah')
                    ->label('Limbah')
                    ->badge()
                    ->color('gray')
                    ->limitList(2)
                    ->expandableLimitedList(),
                Tables\Columns\TextColumn::make('kawasan')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')->badge()->sortable(),
                Tables\Columns\TextColumn::make('jadwal_jemput')
                    ->label('Jadwal')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('-'),
                Tables\Columns\TextColumn::make('penanggungJawab.name')
                    ->label('PIC internal')
                    ->placeholder('-')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('sumber')->badge()->color('gray')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(StatusPengajuan::class)
                    ->multiple(),
                Tables\Filters\Filter::make('tanggal_masuk')
                    ->form([
                        Forms\Components\DatePicker::make('dari'),
                        Forms\Components\DatePicker::make('sampai'),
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
                        ->label('Ubah status')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')->options(StatusPengajuan::class)->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion(),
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
            ->label('Ubah status')
            ->icon('heroicon-o-arrow-path')
            ->color('primary')
            ->fillForm(fn (PengajuanLimbah $record) => [
                'status'        => $record->status,
                'jadwal_jemput' => $record->jadwal_jemput,
            ])
            ->form([
                Forms\Components\Select::make('status')
                    ->options(StatusPengajuan::class)
                    ->required()
                    ->live(),
                Forms\Components\DatePicker::make('jadwal_jemput')
                    ->label('Jadwal penjemputan')
                    ->native(false)
                    // State bisa berupa enum (saat form diisi dari record) atau string (setelah diubah).
                    ->required(fn (Forms\Get $get) => StatusPengajuan::tryFrom(
                        $get('status') instanceof StatusPengajuan ? $get('status')->value : (string) $get('status')
                    ) === StatusPengajuan::Dijadwalkan),
                Forms\Components\Textarea::make('catatan')
                    ->label('Tambah catatan internal')
                    ->rows(2),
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
            ->successNotificationTitle('Status diperbarui');
    }

    // ============================================================ Infolist

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Group::make([
                Infolists\Components\Section::make('Data pemohon')
                    ->icon('heroicon-o-building-office-2')
                    ->columns(2)
                    ->schema([
                        Infolists\Components\TextEntry::make('nama_perusahaan'),
                        Infolists\Components\TextEntry::make('nama_pic')
                            ->label('PIC')
                            ->formatStateUsing(fn (PengajuanLimbah $record) => $record->nama_pic . ($record->jabatan_pic ? " ({$record->jabatan_pic})" : '')),
                        Infolists\Components\TextEntry::make('telepon')
                            ->label('Telepon / WA')
                            ->url(fn (PengajuanLimbah $record) => "https://wa.me/{$record->telepon_wa}", shouldOpenInNewTab: true)
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->color('success')
                            ->copyable(),
                        Infolists\Components\TextEntry::make('email')
                            ->url(fn (PengajuanLimbah $record) => $record->email ? "mailto:{$record->email}" : null)
                            ->placeholder('-')
                            ->copyable(),
                    ]),

                Infolists\Components\Section::make('Lokasi & jadwal')
                    ->icon('heroicon-o-map-pin')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('alamat_penjemputan')
                            ->columnSpanFull()
                            ->url(fn (PengajuanLimbah $record) => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($record->alamat_penjemputan . ' Batam'), shouldOpenInNewTab: true),
                        Infolists\Components\TextEntry::make('kawasan')->placeholder('-'),
                        Infolists\Components\TextEntry::make('tanggal_diinginkan')->date('d M Y')->placeholder('-'),
                        Infolists\Components\TextEntry::make('frekuensi')
                            ->formatStateUsing(fn (string $state) => config("pengajuan.frekuensi.{$state}", $state)),
                    ]),

                Infolists\Components\Section::make('Daftar limbah')
                    ->icon('heroicon-o-beaker')
                    ->schema([
                        Infolists\Components\RepeatableEntry::make('items')
                            ->hiddenLabel()
                            ->columns(4)
                            ->schema([
                                Infolists\Components\TextEntry::make('jenis_limbah')->weight('bold'),
                                Infolists\Components\TextEntry::make('perkiraan_volume')
                                    ->label('Volume')
                                    ->formatStateUsing(fn ($state, $record) => rtrim(rtrim(number_format((float) $state, 2, ',', '.'), '0'), ',') . ' ' . $record->satuan_label),
                                Infolists\Components\TextEntry::make('kemasan_label')->label('Kemasan')->placeholder('-'),
                                Infolists\Components\TextEntry::make('keterangan')->placeholder('-'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Foto & catatan pemohon')
                    ->icon('heroicon-o-photo')
                    ->schema([
                        Infolists\Components\ImageEntry::make('foto')
                            ->hiddenLabel()
                            ->disk(config('pengajuan.upload.disk'))
                            ->visibility('private')
                            ->height(160)
                            ->limit(10)
                            ->placeholder('Tidak ada foto'),
                        Infolists\Components\TextEntry::make('catatan')->placeholder('-'),
                    ]),
            ])->columnSpan(['lg' => 2]),

            Infolists\Components\Group::make([
                Infolists\Components\Section::make('Tindak lanjut')
                    ->icon('heroicon-o-clipboard-document-check')
                    ->schema([
                        Infolists\Components\TextEntry::make('kode')->copyable()->weight('bold'),
                        Infolists\Components\TextEntry::make('status')->badge(),
                        Infolists\Components\TextEntry::make('jadwal_jemput')->label('Jadwal penjemputan')->date('d M Y')->placeholder('Belum dijadwalkan'),
                        Infolists\Components\TextEntry::make('penanggungJawab.name')->label('Ditangani oleh')->placeholder('-'),
                        Infolists\Components\TextEntry::make('catatan_internal')
                            ->label('Catatan internal')
                            ->placeholder('-')
                            ->formatStateUsing(fn (?string $state) => nl2br(e($state)))
                            ->html(),
                    ]),
                Infolists\Components\Section::make('Info sistem')
                    ->collapsed()
                    ->schema([
                        Infolists\Components\TextEntry::make('sumber')->badge()->color('gray'),
                        Infolists\Components\TextEntry::make('created_at')->label('Masuk')->dateTime('d M Y H:i'),
                        Infolists\Components\TextEntry::make('updated_at')->label('Diperbarui')->since(),
                        Infolists\Components\TextEntry::make('ip_address')->label('IP')->placeholder('-'),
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
        return 'Pengajuan baru belum ditindaklanjuti';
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
