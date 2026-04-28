<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 TextInput::make('title')->required(),

        TextInput::make('slug')
            ->required()
            ->unique(ignoreRecord: true),


        RichEditor::make('content'),

        Toggle::make('is_published'),
            ]);
    }
}
