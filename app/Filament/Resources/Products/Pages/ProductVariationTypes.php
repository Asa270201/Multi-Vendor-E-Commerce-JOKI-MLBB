<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Support\Enums\Icon;
use Filament\Support\Facades\FilamentIcon;
use Filament\Resources\Pages\Page;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use App\Enums\ProductVariationTypesEnum;

class ProductVariationTypes extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Product Variation Types';
    
    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            Repeater::make('variationTypes')
                ->relationship()
                ->collapsible()
                ->defaultItems(1)
                ->addActionLabel('Add New Variation Type')
                ->columns(2)
                ->columnSpan(2)
                ->schema([
                    TextInput::make('name')
                        ->label(false)
                        ->required(),
                    Select::make('type')
                        ->label(false)
                        ->options(ProductVariationTypesEnum::label())
                        ->required(),
                    Repeater::make('options')
                        ->relationship()
                        ->collapsible()
                        ->schema([
                            TextInput::make('name')
                                ->columnSpan(2)
                                ->required(),
                            SpatieMediaLibraryFileUpload::make('images')
                                ->image()
                                ->multiple()
                                ->openable()
                                ->panelLayout('grid')
                                ->collection('images')
                                ->reorderable()
                                ->appendFiles()
                                ->preserveFilenames()
                                ->columnSpan(3),
                        ])
                        ->columnSpan(2)
                ]),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Delete Product'),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public static function getNavigationLabel(): string
    {
        return 'Product Variation Types';
    }

    public static function getNavigationIcon(): string
    {
        return static::$navigationIcon
            ?? FilamentIcon::resolve('panels::resources.pages.edit-record')
            ?? 'heroicon-c-list-bullet';
    }
}
