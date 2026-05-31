<?php

namespace App\Filament\Resources\MuridBarus\Pages;

use App\Filament\Resources\MuridBarus\MuridBaruResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMuridBaru extends EditRecord
{
    protected static string $resource = MuridBaruResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
