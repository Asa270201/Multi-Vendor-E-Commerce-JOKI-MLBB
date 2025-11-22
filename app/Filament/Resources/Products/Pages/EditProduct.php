<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use App\Filament\Resources\Products\Schemas\ProductForm;
use Filament\Support\Enums\Icon;
use Filament\Support\Facades\FilamentIcon;

class EditProduct extends EditRecord
{
    protected static string $resource = ProductResource::class;


    public function form(Schema $schema): Schema
    {
        return $schema->schema(
            ProductForm::schema() 
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public static function getNavigationLabel(): string
    {
        return 'Edit Product';
    }

    public static function getNavigationIcon(): string
    {
        return static::$navigationIcon
            ?? FilamentIcon::resolve('panels::resources.pages.edit-record')
            ?? 'heroicon-o-pencil-square';
    }
}
