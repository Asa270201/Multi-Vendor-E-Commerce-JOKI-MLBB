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

class ProductImages extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Product Images';

    public function form(Schema $schema): Schema
    {
        return $schema->schema([
            SpatieMediaLibraryFileUpload::make('images')
                ->label(false)
                ->image()
                ->multiple()
                ->openable()
                ->panelLayout('grid')
                ->collection('images')
                ->reorderable()
                ->appendFiles()
                ->preserveFilenames()
                ->columnSpan(2),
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
        return 'Image Product';
    }

    public static function getNavigationIcon(): string
    {
        return static::$navigationIcon
            ?? FilamentIcon::resolve('panels::resources.pages.edit-record')
            ?? 'heroicon-s-photo';
    }
}
