<?php

namespace App\Filament\Resources\Experiences\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('role')->options([
                    'webDev' => 'Web Developer',
                    'mobileDev' => 'Mobile Developer',
                    'designer' => 'Designer',
                    'pm' => 'Project Manager',
                    'other' => 'Other',
                ])
                    ->required(),
                TextInput::make('company_name')
                    ->required(),
                DatePicker::make('start_date')->default(now())->displayFormat('d/m/y'),
                DatePicker::make('end_date')->default(now())->displayFormat('d/m/y'),
                TextInput::make('company_url')->url(),
                Select::make('job_type')
                    ->options(['remote' => 'Remote', 'onsite' => 'Onsite']),
            ]);
    }
}
