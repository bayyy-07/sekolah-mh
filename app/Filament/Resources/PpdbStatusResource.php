<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PpdbStatusResource\Pages;
use App\Models\PpdbStatus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PpdbStatusResource extends Resource
{
    protected static ?string $model = PpdbStatus::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
    protected static ?string $navigationLabel = 'Status PPDB';
    protected static ?string $navigationGroup = 'PPDB';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('ppdb_user_id')
                ->label('Peserta')
                ->relationship(
                    name: 'ppdbUser',
                    titleAttribute: 'nama'   // Kolom nama di PpdbUser
                )
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Section::make('Status Biodata')->schema([
                Forms\Components\Select::make('biodata_status')
                    ->label('Status Biodata')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ])
                    ->required(),
            ]),

            Forms\Components\Section::make('Status Berkas')->schema([
                Forms\Components\Select::make('berkas_status')
                    ->label('Status Berkas')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ])
                    ->required(),
            ]),

            Forms\Components\Section::make('Hasil Akhir')->schema([
                Forms\Components\Select::make('final_status')
                    ->label('Status Akhir')
                    ->options([
                        'pending' => 'Pending',
                        'approved' => 'Lolos',
                        'rejected' => 'Tidak Lolos',
                    ])
                    ->required(),
            ]),

            Forms\Components\Textarea::make('note')
                ->label('Catatan')
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('ppdbUser.nama')
                ->label('Nama Peserta')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('ppdbUser.biodata.nisn')
                ->label('NISN')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('ppdbUser.files.kk')
                ->label('KK')
                ->formatStateUsing(fn ($state) => $state ? 'Lihat File' : '-')
                ->url(fn ($record) =>
                    $record->ppdbUser->files?->kk
                        ? route('ppdb.file.download', 'kk')
                        : null
                )
                ->openUrlInNewTab(),

            Tables\Columns\TextColumn::make('ppdbUser.files.rapor')
                ->label('Rapor')
                ->formatStateUsing(fn ($state) => $state ? 'Lihat File' : '-')
                ->url(fn ($record) =>
                    $record->ppdbUser->files?->kk
                        ? route('ppdb.file.download', 'rapor')
                        : null
                )
                ->openUrlInNewTab(),

            Tables\Columns\TextColumn::make('ppdbUser.files.pas_foto')
                ->label('pas_foto')
                ->formatStateUsing(fn ($state) => $state ? 'Lihat File' : '-')
                ->url(fn ($record) =>
                    $record->ppdbUser->files?->kk
                        ? route('ppdb.file.download', 'pas_foto')
                        : null
                )
                ->openUrlInNewTab(),    

            Tables\Columns\BadgeColumn::make('biodata_status')
                ->label('Biodata')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger' => 'rejected',
                ]),

            Tables\Columns\BadgeColumn::make('berkas_status')
                ->label('Berkas')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger' => 'rejected',
                ]),

            Tables\Columns\BadgeColumn::make('final_status')
                ->label('Final')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger' => 'rejected',
                ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->defaultSort('id', 'DESC');
}

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPpdbStatuses::route('/'),
            'create' => Pages\CreatePpdbStatus::route('/create'),
            'edit' => Pages\EditPpdbStatus::route('/{record}/edit'),
        ];
    }
}
