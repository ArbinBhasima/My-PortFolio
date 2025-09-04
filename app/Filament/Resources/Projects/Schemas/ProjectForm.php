<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title'),
                FileUpload::make('image')
                    ->image()
                    ->columnSpan(2),
                TextInput::make('url')->url(),
                TextInput::make('keywords')->label("seperated by,"),
                Textarea::make('discription')
                    ->columnSpanFull(),
            ]);
    }
}
