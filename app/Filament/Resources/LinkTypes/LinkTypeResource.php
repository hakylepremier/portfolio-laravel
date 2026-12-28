<?php

namespace App\Filament\Resources\LinkTypes;

use App\Filament\Resources\LinkTypes\Pages\CreateLinkType;
use App\Filament\Resources\LinkTypes\Pages\EditLinkType;
use App\Filament\Resources\LinkTypes\Pages\ListLinkTypes;
use App\Filament\Resources\LinkTypes\Schemas\LinkTypeForm;
use App\Filament\Resources\LinkTypes\Tables\LinkTypesTable;
use App\Filament\Support\Resource;
use App\Models\LinkType;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class LinkTypeResource extends Resource
{
    protected static ?string $model = LinkType::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Labels';

    protected static ?int $navigationSort = 6;

    protected static ?string $intro = 'The name a link gets when it has no title of its own.';

    public static function form(Schema $schema): Schema
    {
        return LinkTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return LinkTypesTable::configure($table);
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
            'index' => ListLinkTypes::route('/'),
            'create' => CreateLinkType::route('/create'),
            'edit' => EditLinkType::route('/{record}/edit'),
        ];
    }
}
