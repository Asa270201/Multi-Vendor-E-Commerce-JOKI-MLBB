<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Enums\ProductStatusEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;


class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // SpatieMediaLibraryImageColumn::make('images')
                //     ->collection('images')
                //     ->limit(1)
                //     ->disk('public')             
                //     ->conversion('thumb'),
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state) => ProductStatusEnum::colors()[$state] ?? 'gray'),
                TextColumn::make('department.name')
                    ->label('Department'),
                TextColumn::make('category.name')
                    ->label('Category'),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Created'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ProductStatusEnum::label()),
                SelectFilter::make('department_id')
                    ->relationship('department', 'name'),
                SelectFilter::make('category_id')
                    ->relationship('category', 'name'),

            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
