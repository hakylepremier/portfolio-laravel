<?php

namespace App\Filament\Blocks;

use App\Enums\Theme;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Each block name matches a view in resources/views/components/blocks.
 * To add a new kind of visual, add a block here and a view with the same name.
 */
class CaseStudyBlocks
{
    /**
     * Everything that can go in a case study.
     *
     * @return array<Block>
     */
    public static function body(): array
    {
        return [self::text(), ...self::visuals(homepage: false), self::note()];
    }

    /**
     * The visuals only. Case studies are on a light background, and the homepage uses the project's own.
     *
     * @return array<Block>
     */
    public static function visuals(bool $homepage = true): array
    {
        return [self::drawing($homepage), self::bars(), self::timeline(), self::steps(), self::picture()];
    }

    /**
     * The one-off visuals in resources/views/drawings.
     *
     * @return array<string, string> file name => readable name
     */
    public static function drawings(): array
    {
        return collect(File::glob(resource_path('views/drawings/*.blade.php')))
            ->map(fn (string $path): string => basename($path, '.blade.php'))
            ->mapWithKeys(fn (string $name): array => [$name => Str::headline($name)])
            ->all();
    }

    private static function text(): Block
    {
        return Block::make('text')
            ->label(fn (?array $state): string => $state['heading'] ?? null ?: 'Text')
            ->icon('heroicon-o-document-text')
            ->schema([
                TextInput::make('heading')
                    ->helperText('Starts a new part of the page. Leave it empty to continue the part above.'),
                MarkdownEditor::make('body')
                    ->required()
                    ->fileAttachmentsDisk('public')
                    ->fileAttachmentsDirectory('attachments')
                    ->helperText('In a table, <mark>text</mark> turns amber, for problems. Put dates and amounts in `backticks`.'),
            ]);
    }

    private static function note(): Block
    {
        return Block::make('note')
            ->label('Small print')
            ->icon('heroicon-o-information-circle')
            ->maxItems(1)
            ->schema([
                Textarea::make('body')
                    ->hiddenLabel()
                    ->required()
                    ->helperText('Always shown at the end of the page.'),
            ]);
    }

    private static function drawing(bool $homepage): Block
    {
        return Block::make('drawing')
            ->label('Custom drawing')
            ->icon('heroicon-o-paint-brush')
            ->schema([
                Select::make('name')
                    ->options(fn (): array => self::drawings())
                    ->required()
                    ->live(),
                View::make('filament.drawing-preview')
                    ->visible(fn (Get $get): bool => array_key_exists($get('name') ?? '', self::drawings()))
                    ->viewData(fn (Get $get): array => ['name' => $get('name'), 'theme' => self::theme($homepage, $get)]),
                self::caption(),
            ]);
    }

    private static function theme(bool $homepage, Get $get): string
    {
        $theme = $homepage ? $get('../../../theme') : Theme::Light;

        return $theme instanceof Theme ? $theme->value : ($theme ?? Theme::Dark->value);
    }

    private static function bars(): Block
    {
        return Block::make('bars')
            ->label('Comparison bars')
            ->icon('heroicon-o-chart-bar')
            ->schema([
                Repeater::make('items')
                    ->schema([
                        TextInput::make('label')->required()->placeholder('By hand'),
                        TextInput::make('value')->required()->placeholder('2–3 weeks')->helperText('Shown as written'),
                        TextInput::make('percent')->label('Bar length (%)')->numeric()->minValue(0)->maxValue(100)->required(),
                        Toggle::make('highlight')->label('Blue')->inline(false),
                    ])
                    ->columns(4)
                    ->minItems(1)
                    ->defaultItems(2),
                self::caption(),
            ]);
    }

    private static function timeline(): Block
    {
        return Block::make('timeline')
            ->icon('heroicon-o-calendar-days')
            ->schema([
                Repeater::make('segments')
                    ->schema([
                        TextInput::make('label')->required()->placeholder('Basic'),
                        TextInput::make('dates')->placeholder('1 Jan to 30 Jun'),
                        TextInput::make('size')->label('Width share')->numeric()->minValue(1)->default(1)->required(),
                        Toggle::make('highlight')->label('Blue')->inline(false),
                    ])
                    ->columns(4)
                    ->minItems(1)
                    ->defaultItems(2),
                Repeater::make('markers')
                    ->schema([
                        TextInput::make('label')->required()->placeholder('Claim A'),
                        TextInput::make('date')->placeholder('14 Mar'),
                        TextInput::make('position')->label('Position (%)')->numeric()->minValue(0)->maxValue(100)->required(),
                    ])
                    ->columns(3)
                    ->defaultItems(0),
                self::caption(),
            ]);
    }

    private static function steps(): Block
    {
        return Block::make('steps')
            ->icon('heroicon-o-queue-list')
            ->schema([
                Repeater::make('items')
                    ->schema([
                        TextInput::make('label')->required()->placeholder('Upload it'),
                        TextInput::make('detail')->placeholder('once, even on retry'),
                        Toggle::make('highlight')->label('Blue')->inline(false),
                    ])
                    ->columns(3)
                    ->minItems(1)
                    ->defaultItems(3),
                self::caption(),
            ]);
    }

    private static function picture(): Block
    {
        return Block::make('picture')
            ->icon('heroicon-o-photo')
            ->schema([
                FileUpload::make('file')
                    ->image()
                    ->disk('public')
                    ->visibility('public')
                    ->directory('case-studies')
                    ->required(),
                TextInput::make('alt')->label('Description for screen readers')->required(),
                self::caption(),
            ]);
    }

    private static function caption(): TextInput
    {
        return TextInput::make('caption');
    }
}
