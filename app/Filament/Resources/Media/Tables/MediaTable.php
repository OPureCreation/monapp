<?php

namespace App\Filament\Resources\Media\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class MediaTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // Aperçu de l'image
    ImageColumn::make('path')
    ->label('Image')
    ->disk('public')
    ->height(70)
    ->width(70)
    ->extraImgAttributes([
        'class' => 'rounded-lg object-cover',
    ]),
    
                // Date d'upload
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime()
                    ->sortable(),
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