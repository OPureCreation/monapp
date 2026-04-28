<?php

namespace App\Filament\Resources\Familles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class FamillesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('api_id')
                    ->label('ID API')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('libelle')
                    ->label('Libellé')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('sous_familles_count')
                    ->counts('sousFamilles')
                    ->label('Sous-familles'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
