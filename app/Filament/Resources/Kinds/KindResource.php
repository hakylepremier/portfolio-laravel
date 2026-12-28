<?php

namespace App\Filament\Resources\Kinds;

use App\Filament\Resources\Kinds\Pages\CreateKind;
use App\Filament\Resources\Kinds\Pages\EditKind;
use App\Filament\Resources\Kinds\Pages\ListKinds;
use App\Filament\Resources\Kinds\Schemas\KindForm;
use App\Filament\Resources\Kinds\Tables\KindsTable;
use App\Models\Kind;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class KindResource extends Resource
{
    protected static ?string $model = Kind::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArchiveBox;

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
