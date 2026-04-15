<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlumniReviewResource\Pages;
use App\Models\AlumniReview;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlumniReviewResource extends Resource
{
    protected static ?string $model = AlumniReview::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\TextInput::make('name')
                    ->required(),

                Forms\Components\TextInput::make('angkatan')
                    ->required(),

                Forms\Components\TextInput::make('position')
                    ->required(),

                Forms\Components\Textarea::make('review')
                    ->label('Ulasan Alumni')
                    ->rows(4)
                    ->reactive() 
                    ->helperText(function ($state) {
                        $count = str_word_count(strip_tags($state ?? ''));
                        return "{$count} / 30 kata";
                    })
                    ->rule(function ($get) {
                        return function (string $attribute, $value, $fail) {
                            $count = str_word_count(strip_tags($value));

                            if ($count > 30) {
                                $fail("Ulasan maksimal 30 kata ({$count}/30).");
                            }
                        };
                    })
                    ->required(),

                Forms\Components\FileUpload::make('photo')
                    ->image()
                    ->directory('alumni')
                    ->required(),

                Forms\Components\Toggle::make('is_active')
                    ->default(true),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('angkatan'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAlumniReviews::route('/'),
            'create' => Pages\CreateAlumniReview::route('/create'),
            'edit'   => Pages\EditAlumniReview::route('/{record}/edit'),
        ];
    }
}
