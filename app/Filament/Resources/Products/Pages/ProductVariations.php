<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentIcon;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;

class ProductVariations extends EditRecord
{
    protected static string $resource = ProductResource::class;

    protected static ?string $title = 'Variation';
    
    public function form(Schema $schema): Schema
    {
        $types = $this->record->variationTypes;
        $field = [];
        foreach ($types as $type) {
            $field[] = TextInput::make('variation_type_' . ($type->id).'.id')
                ->hidden();
            $field[] = TextInput::make('variation_type_' . ($type->id).'.name')
                ->label($type->name);
        }
        return $schema->schema([
            Repeater::make('variations')
                ->label(false)
                ->collapsible()
                ->addable(false)
                ->defaultItems(1)
                ->schema(
                    // unpack $field dan tambahkan field quantity & price
                    array_merge($field, [
                        TextInput::make('quantity')
                            ->label('Quantity')
                            ->numeric(),
                        TextInput::make('price')
                            ->label('Price')
                            ->numeric(),
                    ])
                )
                ->columns(2)
                ->columnSpan('2'),
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->label('Delete Product'),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Mutate data sebelum diisi ke dalam form jika diperlukan
        $variations = $this->record->variations()->get()->toArray();
        $data['variations'] = $this->mergeCartesianWithExisting($this->record->variationTypes, $variations);
        return $data;
    }

    private function mergeCartesianWithExisting($variationTypes, $existingVariations)
    {
       $defaultQuantity = $this->record->quantity;
       $defaultPrice = $this->record->price;
       $cartesianProduct = $this->cartesianProduct($variationTypes, $defaultQuantity, $defaultPrice);
       $mergedResult = [];

       foreach ($cartesianProduct as $product){
           $optionIds = collect($product)
                ->filter(fn($value, $key) => str_starts_with($key, 'variation_type_'))
                ->map(fn($option) => $option['id'])
                ->values()
                ->toArray();

            $match = array_filter($existingVariations, function ($existingOption) use ($optionIds) {
                return ($existingOption['variation_type_option_ids'] ?? []) === $optionIds;
            });

            if (!empty($match)) {
                $existingEntry = reset($match);
                $product['quantity'] = $existingEntry['quantity'] ?? $defaultQuantity;
                $product['price'] = $existingEntry['price'] ?? $defaultPrice;
            } else {
                $product['quantity'] = $defaultQuantity;
                $product['price'] = $defaultPrice;
            }

            $mergedResult[] = $product;
       }
       return $mergedResult;
    }
    
    private function cartesianProduct($variationTypes, $defaultQuantity = null, $defaultPrice = null): array
    {
        $result = [[]];

        foreach ($variationTypes as $variationType) {
            $temp = [];
            foreach ($variationType->options as $option) {
                foreach ($result as $combination) {
                    $newCombination = ($combination + [
                        'variation_type_' . $variationType->id => [
                            'id' => $option->id,
                            'name' => $option->name,
                            'label' => $variationType->name,
                        ],
                    ]);
                    $temp[] = $newCombination;
                }
            }
            $result = $temp;
        }

        foreach ($result as & $combination) {
            if (count($combination) === count($variationTypes)) {
                $combination['quantity'] = $defaultQuantity;
                $combination['price'] = $defaultPrice;
            }
        }
        unset($combination);

        return $result;
    }   

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    public static function getNavigationLabel(): string
    {
        return 'Variation';
    }

    public static function getNavigationIcon(): string
    {
        return static::$navigationIcon
            ?? FilamentIcon::resolve('panels::resources.pages.edit-record')
            ?? 'heroicon-o-clipboard-document-list';
    }
}
