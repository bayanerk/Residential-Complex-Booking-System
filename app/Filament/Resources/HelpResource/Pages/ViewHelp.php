<?php

namespace App\Filament\Resources\HelpResource\Pages;

use App\Filament\Resources\HelpResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHelp extends ViewRecord
{
    protected static string $resource = HelpResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
