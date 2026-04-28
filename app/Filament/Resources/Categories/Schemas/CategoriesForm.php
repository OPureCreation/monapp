<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class CategoriesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')          // champ obligatoire pour éviter l'erreur NOT NULL
                    ->label('Nom de la catégorie')
                    ->extraAttributes([
                        'class' => 'bg-gray-100 rounded-xl border-none'
                    ])
                    ->required()
                    ->maxLength(255),           // facultatif, mais recommandé
                   
                    TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true), // permet de ne pas bloquer la mise à jour d'une catégorie existante
                   
                Textarea::make('description')
                    ->label('Description')
                    ->rows(3)        // hauteur du champ textarea
                    ->maxLength(1000) // facultatif, pour éviter des textes trop longs
                    ->nullable(),    // autorise la description vide
            ]);
      
    }
}
