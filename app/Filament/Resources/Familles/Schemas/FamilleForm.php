<?php

namespace App\Filament\Resources\Familles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;

class FamilleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('api_id')
                    ->label('ID API')
                    ->numeric()
                    ->required()
                    ->unique(),

                TextInput::make('libelle')
                    ->label('Libellé')
                    ->maxLength(255),
            ]);
    }
}
