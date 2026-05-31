<?php

namespace App\Filament\Resources\MuridBarus;

use App\Filament\Resources\MuridBarus\Pages\CreateMuridBaru;
use App\Filament\Resources\MuridBarus\Pages\EditMuridBaru;
use App\Filament\Resources\MuridBarus\Pages\ListMuridBarus;
use App\Filament\Resources\MuridBarus\Pages\ViewMuridBaru;
use App\Filament\Resources\MuridBarus\Schemas\MuridBaruForm;
use App\Filament\Resources\MuridBarus\Tables\MuridBarusTable;
use App\Models\MuridBaru;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MuridBaruResource extends Resource
{
    protected static ?string $model = MuridBaru::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'Data Murid Baru';

    protected static ?string $modelLabel = 'Murid Baru';

    protected static ?string $pluralModelLabel = 'Data Murid Baru';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return MuridBaruForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MuridBarusTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListMuridBarus::route('/'),
            'create' => CreateMuridBaru::route('/create'),
            'view'   => ViewMuridBaru::route('/{record}'),
            'edit'   => EditMuridBaru::route('/{record}/edit'),
        ];
    }
}
