<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RuteResource\Pages;
use App\Filament\Resources\RuteResource\RelationManagers;
use App\Models\Rute;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RuteResource extends Resource
{
    protected static ?string $model = Rute::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
                Forms\Components\TextInput::make('halte_asal')
                    ->label('Asal Halte')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('halte_tujuan')
                    ->label('Tujuan Halte')
                    ->required()
                    ->maxLength(255),

               Forms\Components\TextInput::make('estimasi_waktu')
                    ->label('Estimasi Waktu')
                    ->numeric()
                    ->suffix('menit')
                    ->required(),

                Forms\Components\Select::make('halte_id')
                ->relationship('halte', 'nama_halte')
                ->searchable()
                ->preload()
                ->required(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
                Tables\Columns\TextColumn::make('halte_asal')
                    ->label('Asal Halte')
                    ->searchable(),

                 Tables\Columns\TextColumn::make('halte_tujuan')
                    ->label('halte_tujuan')
                    ->searchable(),

                 Tables\Columns\TextColumn::make('estimasi_waktu')
                    ->label('waktu')
                    ->suffix('menit')
                    ->searchable(),

                Tables\Columns\TextColumn::make('halte.nama_halte')
                    ->label('halte')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRutes::route('/'),
            'create' => Pages\CreateRute::route('/create'),
            'edit' => Pages\EditRute::route('/{record}/edit'),
        ];
    }
}
