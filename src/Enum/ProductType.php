<?php

namespace App\Enum;

enum ProductType: string
{
    case PHYSICAL = 'physical';
    case DIGITAL = 'digital';

    public function label(): string
    {
        return match($this) {
            self::PHYSICAL => 'Produit Physique',
            self::DIGITAL => 'Produit Numérique',
        };
    }
}
