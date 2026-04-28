<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;



class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('Idproduit')->label('Id Produit') ->sortable(),
            TextColumn::make('code_produit')->label('Code Produit') ->sortable(),
            TextColumn::make('libelle')->label('Libéllé Produit') ->sortable(),
            TextColumn::make('id_fam')->label('Id Famille') ->sortable(),
            TextColumn::make('famille')->label('Famille') ->sortable(),
            TextColumn::make('sousfam')->label('Sous Famille') ->sortable(),
            TextColumn::make('id_emb')->label('Id Emballage') ->sortable(),
            TextColumn::make('condt')->label('Conditionnement Produit') ->sortable(),
            TextColumn::make('tva_prod')->label('TVA Produit') ->sortable(),
            TextColumn::make('stock')->label('stock'),
            TextColumn::make('kit')->label('kit'),
            TextColumn::make('actif')->label('Actif'),
            TextColumn::make('propre')->label('Propre'),
            TextColumn::make('livraison')->label('Livraison'),
            TextColumn::make('qtiteProduitKit')->label('qtiteProduiKit'),
            TextColumn::make('prixLocHt')->label('Prix Loc HT'),
            TextColumn::make('prixLocTtc')->label('Prix Loc TTC'),
            TextColumn::make('prixCessionHt')->label('Prix Cession HT'),
            TextColumn::make('prixCessionTtc')->label('Prix Cession TTC'),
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
