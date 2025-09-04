<?php

namespace App\Filament\Resources\ExperienceTasks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExperienceTaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('description')
                    ->required(),
                Select::make('experience_id')
                    ->relationship('experience', 'id')
                    ->required(),
            ]);
    }
}
