<?php

namespace App\Filament\Resources\MuridBarus\Pages;

use App\Filament\Resources\MuridBarus\MuridBaruResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Actions;

class ListMuridBarus extends ListRecords
{
    protected static string $resource = MuridBaruResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('export excel')
            ->label('Export Excel')
            ->url(url('/export')),

            // Action::make('export')
            //     ->label('Export XLSX')
            //     ->icon('heroicon-o-document-arrow-down')
            //     ->url('/admin/murid-barus/export'),
        ];
    }
}
