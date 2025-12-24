<?php

namespace App\Filament\Resources\ItineraryTemplateResource\Pages;

use App\Filament\Resources\ItineraryTemplateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditItineraryTemplate extends EditRecord
{
    protected static string $resource = ItineraryTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
