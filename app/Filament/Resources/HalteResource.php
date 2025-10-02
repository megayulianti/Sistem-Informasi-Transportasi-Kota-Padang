<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HalteResource\Pages;
use App\Models\Halte;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Cheesegrits\FilamentGoogleMaps\Fields\Map;

class HalteResource extends Resource
{
    protected static ?string $model = Halte::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_halte')
                    ->label('Nama Halte')
                    ->required()
                    ->maxLength(255),

                Map::make('lokasi')
                    ->label('Lokasi Halte')
                    ->defaultLocation([-6.200000, 106.816666]) // default Jakarta
                    ->defaultZoom(12)
                    ->draggable()
                    ->clickable()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_halte')
                    ->label('Nama Halte')
                    ->searchable(),

                Tables\Columns\TextColumn::make('lokasi.lat')
                    ->label('Latitude')
                    ->sortable(),

                Tables\Columns\TextColumn::make('lokasi.lng')
                    ->label('Longitude')
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHaltes::route('/'),
            'create' => Pages\CreateHalte::route('/create'),
            'edit' => Pages\EditHalte::route('/{record}/edit'),
        ];
    }
}
