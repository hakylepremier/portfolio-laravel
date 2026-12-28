<?php

namespace App\Filament\Resources\Stacks;

use App\Filament\Resources\Stacks\Pages\CreateStack;
use App\Filament\Resources\Stacks\Pages\EditStack;
use App\Filament\Resources\Stacks\Pages\ListStacks;
use App\Filament\Resources\Stacks\Schemas\StackForm;
use App\Filament\Resources\Stacks\Tables\StacksTable;
use App\Filament\Support\Resource;
use App\Models\Stack;
use BackedEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StackResource extends Resource
{
    protected static ?string $model = Stack::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquare3Stack3d;

    protected static string|UnitEnum|null $navigationGroup = 'Labels';

    protected static ?int $navigationSort = 1;

    protected static ?string $intro = 'The tools behind "Built with" on a project page.';

    public static function form(Schema $schema): Schema
    {
        return StackForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StacksTable::configure($table);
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
            'index' => ListStacks::route('/'),
            'create' => CreateStack::route('/create'),
            'edit' => EditStack::route('/{record}/edit'),
        ];
    }
}
