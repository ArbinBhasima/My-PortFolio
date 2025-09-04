<?php

namespace App\Filament\Resources\Images\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                ->required()
                ->image()
                ->columnSpan(2),
                TextInput::make('url')->required()
                ->url(),
                TextInput::make('title')->required()
            
            ]);
    }
}
