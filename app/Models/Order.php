<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'number',
    'name',
    'email',
    'phone',
    'company',
    'street',
    'postal_code',
    'city',
    'country',
    'deliver_to_billing',
    'delivery_name',
    'delivery_street',
    'delivery_postal_code',
    'delivery_city',
    'delivery_country',
    'delivery_phone',
    'message',
    'total_cents',
    'currency',
    'status',
])]
class Order extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'deliver_to_billing' => 'boolean',
            'total_cents' => 'integer',
        ];
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function formattedTotal(): ?string
    {
        $this->loadMissing('items');

        if ($this->items->isNotEmpty() && $this->items->every(fn (OrderItem $item): bool => $item->unit_price_cents === null)) {
            return null;
        }

        return Money::format($this->total_cents, $this->currency);
    }
}
