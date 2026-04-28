<?php

namespace App\Filament\Resources\Familles;

use App\Filament\Resources\Familles\Pages\CreateFamille;
use App\Filament\Resources\Familles\Pages\EditFamille;
use App\Filament\Resources\Familles\Pages\ListFamilles;
use App\Filament\Resources\Familles\Schemas\FamilleForm;
use App\Filament\Resources\Familles\Tables\FamillesTable;
use App\Models\Famille;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FamilleResource extends Resource
{
    protected static ?string $model = Famille::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Famille';

    public static function form(Schema $schema): Schema
    {
        return FamilleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FamillesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
              SousFamillesRelationManager::class, 
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFamilles::route('/'),
            'create' => CreateFamille::route('/create'),
            'edit' => EditFamille::route('/{record}/edit'),
        ];
    }
}
