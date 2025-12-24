<?php

namespace App\Filament\Resources\TransportRequestResource\Pages;

use App\Filament\Resources\TransportRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransportRequest extends EditRecord
{
    protected static string $resource = TransportRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
