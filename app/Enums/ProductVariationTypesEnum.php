<?php

namespace App\Enums;

enum ProductVariationTypesEnum: string
{
    case Select = 'select';
    case Radio = 'radio';
    case Image = 'images';

    public static function label(): array
    {
        return [
            self::Select->value => __('Select'),
            self::Radio->value => __('Radio'),
            self::Image->value => __('Images'),
        ];
    }
}
