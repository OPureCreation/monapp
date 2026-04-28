<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\Str;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\Placeholder;

class ProductsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('libelle')
                    ->label('Libelle')
                    ->required()
                    ->maxLength(255),
                    TextInput::make('codeProduit')
                    ->label('Code Produit')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                    TextInput::make('idProduit')
                    ->label('IdProduit')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                      TextInput::make('famille')
                    ->label('Famille')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
               TextInput::make('sousFamille')
                    ->label('Sous Famille')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('idEmballage')
                    ->label('Id Emballage')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('conditionnementProduit')
                    ->label('Conditionnement Produit')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('tvaProduit')
                    ->label('Tva Produit')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('stock')
                    ->label('Stock')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('kit')
                    ->label('Kit')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('qtiteProduitKit')
                    ->label('Quantite Produit Kit')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('prixLocHt')
                    ->label('Prix Location Ht')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('prixLocTtc')
                    ->label('Prix Location TTC')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('prixCessionHt')
                    ->label('Prix Cession HT')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                     TextInput::make('prixcessionTtc')
                    ->label('Prix Cession TTC')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
            ]);
    }
}
