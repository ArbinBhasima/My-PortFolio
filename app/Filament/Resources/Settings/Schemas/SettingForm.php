<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MultiSelect;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

use function Laravel\Prompts\multiselect;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('username'),
                TextInput::make('name'),
                TextInput::make('title'),
                TextInput::make('linkedin_url')->url(),
                TextInput::make('github_url')->url(),
                TextInput::make('insta_url')->url(),
                FileUpload::make('gif')->image()->columnSpan(2),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                Select::make('pronouns')->options([
                    'boy' => 'he/him',
                    'girl'=> 'she/her',
                ]),
                TextInput::make('location'),
                Select::make('languages')
                ->options([
                    'eng' => 'English',
                    'jp'  => 'Japanese',
                    'np'  => 'Nepali',
                    'kr' => 'Korean',
                    'fr' => 'French',
                    'sp' => 'Spanish',
                    'cn' => 'Chinese',
                    'in'=> 'Hindi',
                ])
                ->multiple(),
                TextInput::make('pet'),
            ]);
    }
}
