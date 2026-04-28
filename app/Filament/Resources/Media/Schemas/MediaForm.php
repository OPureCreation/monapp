<?php

namespace App\Filament\Resources\Media\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;

class MediaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
               FileUpload::make('path')
    ->label('Fichier')
    ->image()
    ->directory('media')
    ->disk('public')
    ->visibility('public') // 👈 important
    ->imagePreviewHeight('150') // 👈 preview
    ->preserveFilenames()
            ]);
    }
}
