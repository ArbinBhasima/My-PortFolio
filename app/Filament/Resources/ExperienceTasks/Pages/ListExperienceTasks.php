<?php

namespace App\Filament\Resources\ExperienceTasks\Pages;

use App\Filament\Resources\ExperienceTasks\ExperienceTaskResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExperienceTasks extends ListRecords
{
    protected static string $resource = ExperienceTaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
