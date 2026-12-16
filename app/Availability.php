<?php

namespace App;

enum Availability: string
{
    case InStock = 'in_stock';
    case OnRequest = 'on_request';
    case OutOfStock = 'out_of_stock';

    public function schemaUrl(): string
    {
        return match ($this) {
            self::InStock => 'https://schema.org/InStock',
            self::OutOfStock => 'https://schema.org/OutOfStock',
            self::OnRequest => 'https://schema.org/LimitedAvailability',
        };
    }

    public function googleMerchantValue(): ?string
    {
        return match ($this) {
            self::InStock => 'in_stock',
            self::OutOfStock => 'out_of_stock',
            self::OnRequest => null,
        };
    }
}
