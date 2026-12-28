<?php

namespace App\Filament\Resources\Kinds;

use App\Filament\Resources\Kinds\Pages\CreateKind;
use App\Filament\Resources\Kinds\Pages\EditKind;
use App\Filament\Resources\Kinds\Pages\ListKinds;
use App\Filament\Resources\Kinds\Schemas\KindForm;
use App\Filament\Resources\Kinds\Tables\KindsTable;
use App\Filament\Support\Resource;
use App\Models\Kind;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class KindResource extends Resource
{
    protected static ?string $model = Kind::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArchiveBox;

    protected static string|UnitEnum|null $navigationGroup = 'Labels';

    protected static ?int $navigationSort = 2;

    protected static ?string $intro = 'Groups for the stacks, such as frontend or database.';

    public static function form(Schema $schema): Schema
    {
        return KindForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KindsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKinds::route('/'),
            'create' => CreateKind::route('/create'),
            'edit' => EditKind::route('/{record}/edit'),
        ];
    }
}
