<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use App\Enums\ProductStatusEnum;

class ProductForm
{
    public static function schema(): array
    {
        return [
            TextInput::make('title')
                ->label(__('Title'))
                ->live(onBlur: true)
                ->required()
                ->afterStateUpdated(function (string $operation, $state, callable $set) {
                    $set('slug', Str::slug($state));
                }),

            TextInput::make('slug')
                ->label(__('Slug'))
                ->required(),

            Select::make('department_id')
                ->relationship('department', 'name')
                ->label(__('Department'))
                ->preload()
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(function (callable $set) {
                    $set('category_id', null);
                }),

            Select::make('category_id')
                ->relationship(
                    name: 'category',
                    titleAttribute: 'name',
                    modifyQueryUsing: function (Builder $query, callable $get) {
                        $departmentId = $get('department_id');
                        if ($departmentId) {
                            $query->where('department_id', $departmentId);
                        }
                    }
                )
                ->label(__('Category'))
                ->preload()
                ->searchable()
                ->required(),

            RichEditor::make('description')
                ->label(__('Description'))
                ->required()
                ->toolbarButtons([
                    'bold',
                    'italic',
                    'underline',
                    'strike',
                    'bulletList',
                    'orderedList',
                    'link',
                    'codeBlock',
                    'blockquote',
                    'attachFiles',
                    'redo',
                    'undo',
                    'table',
                ])
                ->columnSpanFull(),

            TextInput::make('price')
                ->label(__('Price'))
                ->numeric()
                ->required(),

            TextInput::make('quantity')
                ->label(__('Quantity'))
                ->integer(),

            Select::make('status')
                ->label(__('Status'))
                ->options(ProductStatusEnum::label())
                ->default(ProductStatusEnum::Draft->value)
                ->required(),
        ];
    }
}
