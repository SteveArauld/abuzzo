<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Collection;

final class Cart
{
    private const SESSION_KEY = 'cart';

    /** @var Collection<int, array{product: Product, quantity: int, unit_cents: ?int, line_cents: ?int}>|null */
    private ?Collection $cachedLines = null;

    /**
     * @return array<int, int>
     */
    public function quantities(): array
    {
        $stored = session(self::SESSION_KEY, []);

        if (! is_array($stored)) {
            return [];
        }

        $quantities = [];

        foreach ($stored as $id => $quantity) {
            $id = (int) $id;
            $quantity = (int) $quantity;

            if ($id > 0 && $quantity > 0) {
                $quantities[$id] = min(99, $quantity);
            }
        }

        return $quantities;
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $quantities = $this->quantities();
        $quantities[$productId] = min(99, ($quantities[$productId] ?? 0) + max(1, $quantity));
        session([self::SESSION_KEY => $quantities]);
        $this->cachedLines = null;
    }

    public function update(int $productId, int $quantity): void
    {
        $quantities = $this->quantities();

        if ($quantity < 1) {
            unset($quantities[$productId]);
        } else {
            $quantities[$productId] = min(99, $quantity);
        }

        session([self::SESSION_KEY => $quantities]);
        $this->cachedLines = null;
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
        $this->cachedLines = null;
    }

    /**
     * @return Collection<int, array{product: Product, quantity: int, unit_cents: ?int, line_cents: ?int}>
     */
    public function lines(): Collection
    {
        if ($this->cachedLines instanceof Collection) {
            return $this->cachedLines;
        }

        $quantities = $this->quantities();

        if ($quantities === []) {
            return $this->cachedLines = collect();
        }

        $products = Product::query()
            ->published()
            ->with(['images', 'category'])
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        $lines = collect();
        $kept = [];

        foreach ($quantities as $id => $quantity) {
            $product = $products->get($id);

            if (! $product instanceof Product) {
                continue;
            }

            $kept[$id] = $quantity;
            $unit = $product->price_gross_cents;
            $lines->push([
                'product' => $product,
                'quantity' => $quantity,
                'unit_cents' => $unit,
                'line_cents' => $unit === null ? null : $unit * $quantity,
            ]);
        }

        if ($kept !== $quantities) {
            session([self::SESSION_KEY => $kept]);
        }

        return $this->cachedLines = $lines;
    }

    public function count(): int
    {
        return (int) $this->lines()->sum('quantity');
    }

    /**
     * @param  Collection<int, array{product: Product, quantity: int, unit_cents: ?int, line_cents: ?int}>|null  $lines
     * @return array{count: int, known_cents: int, unpriced: bool, label: ?string, html: string, checkout: string}
     */
    public function payload(?Collection $lines = null): array
    {
        $lines ??= $this->lines();
        $known = 0;
        $unpriced = false;

        foreach ($lines as $line) {
            if ($line['line_cents'] === null) {
                $unpriced = true;

                continue;
            }

            $known += $line['line_cents'];
        }

        $label = $lines->isEmpty() || ($unpriced && $known === 0)
            ? null
            : Money::format($known);

        $data = [
            'lines' => $lines,
            'total' => $label,
            'unpriced' => $unpriced,
        ];

        return [
            'count' => (int) $lines->sum('quantity'),
            'known_cents' => $known,
            'unpriced' => $unpriced,
            'label' => $label,
            'html' => view('partials.storefront.cart-lines', $data)->render(),
            'checkout' => view('partials.storefront.checkout-lines', $data)->render(),
        ];
    }
}
