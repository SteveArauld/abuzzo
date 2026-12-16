<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, Cart $cart): RedirectResponse
    {
        $lines = $cart->lines();

        if ($lines->isEmpty()) {
            return back()->withErrors([
                'cart' => 'Der Warenkorb ist leer. Bitte wählen Sie zuerst eine Maschine.',
            ]);
        }

        $data = $request->validated();
        $sameAddress = (bool) $data['deliver_to_billing'];
        $payload = $cart->payload($lines);

        $order = DB::transaction(function () use ($data, $lines, $sameAddress, $payload): Order {
            $order = Order::query()->create([
                'number' => 'TMP-'.Str::uuid(),
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'company' => $data['company'] ?? null,
                'street' => $data['street'],
                'postal_code' => $data['postal_code'],
                'city' => $data['city'],
                'country' => $data['country'],
                'deliver_to_billing' => $sameAddress,
                'delivery_name' => $sameAddress ? null : ($data['delivery_name'] ?? null),
                'delivery_street' => $sameAddress ? null : ($data['delivery_street'] ?? null),
                'delivery_postal_code' => $sameAddress ? null : ($data['delivery_postal_code'] ?? null),
                'delivery_city' => $sameAddress ? null : ($data['delivery_city'] ?? null),
                'delivery_country' => $sameAddress ? null : ($data['delivery_country'] ?? null),
                'delivery_phone' => $sameAddress ? null : ($data['delivery_phone'] ?? null),
                'message' => $data['message'] ?? null,
                'total_cents' => $payload['known_cents'],
                'currency' => 'EUR',
                'status' => 'received',
            ]);

            $order->update([
                'number' => sprintf('AB-%s-%04d', now()->format('ymd'), $order->id),
            ]);

            foreach ($lines as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'name' => $line['product']->name,
                    'sku' => $line['product']->sku,
                    'quantity' => $line['quantity'],
                    'unit_price_cents' => $line['unit_cents'],
                ]);
            }

            return $order->load('items');
        });

        $customerMailed = $this->send($order, $order->email, false);
        $admin = config('shop.company.email');
        $adminMailed = is_string($admin) && $admin !== ''
            ? $this->send($order, $admin, true)
            : false;

        $cart->clear();

        return redirect()
            ->route('checkout')
            ->with('order_number', $order->number)
            ->with('customer_mailed', $customerMailed)
            ->with('admin_mailed', $adminMailed);
    }

    private function send(Order $order, string $recipient, bool $forAdmin): bool
    {
        try {
            Mail::to($recipient)->send(new OrderConfirmation($order, $forAdmin));

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
