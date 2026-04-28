<?php

namespace App\Filament\Resources\Familles\RelationManagers;

use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class SousFamillesRelationManager extends RelationManager
{
    protected static string $relationship = 'sousFamilles';

    protected static ?string $title = 'Sous-familles';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('api_id')
                    ->label('ID API')
                    ->numeric()
                    ->required()
                    ->unique(ignoreRecord: true),

                TextInput::make('libelle')
                    ->label('Libellé')
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('api_id')
                    ->label('ID API')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('libelle')
                    ->label('Libellé')
                    ->sortable()
                    ->searchable(),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }
}