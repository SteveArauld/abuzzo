<?php

namespace Tests\Feature;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_product_can_be_added_to_the_cart_without_an_account(): void
    {
        $product = Product::factory()->create();

        $this->postJson(route('cart.store'), [
            'product_id' => $product->id,
        ])->assertOk()->assertJsonPath('count', 1);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee($product->name, false)
            ->assertSee('An die oben angegebene Adresse liefern', false)
            ->assertSee('logo-abruzzo-light.png', false);
    }

    public function test_an_order_to_the_same_address_is_confirmed_and_mailed(): void
    {
        Mail::fake();
        config(['shop.company.email' => 'shop@example.com']);

        $product = Product::factory()->create(['name' => 'Spalter Nord']);

        $this->postJson(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertOk();

        $response = $this->post(route('orders.store'), $this->orderPayload());

        $response->assertRedirect(route('checkout'));

        $order = Order::query()->firstOrFail();

        $this->assertSame('Spalter Nord', $order->items()->firstOrFail()->name);
        $this->assertTrue($order->deliver_to_billing);
        $this->assertNull($order->delivery_street);
        $this->assertSame(2, $order->items()->firstOrFail()->quantity);

        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail): bool {
            return $mail->hasTo('anna@example.com') && $mail->forAdmin === false;
        });
        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail): bool {
            return $mail->hasTo('shop@example.com') && $mail->forAdmin === true;
        });

        $html = (new OrderConfirmation($order->load('items'), true))->render();
        $this->assertStringContainsString('#1D503D', $html);
        $this->assertStringContainsString('logo-abruzzo-light.png', $html);
        $this->assertStringContainsString($order->number, $html);

        $this->get(route('checkout'))
            ->assertOk()
            ->assertSee($order->number, false)
            ->assertSee('wurde aufgenommen', false);
    }

    public function test_a_different_delivery_address_is_required_when_requested(): void
    {
        $product = Product::factory()->create();
        $this->postJson(route('cart.store'), ['product_id' => $product->id])->assertOk();

        $this->post(route('orders.store'), $this->orderPayload([
            'deliver_to_billing' => '0',
        ]))->assertSessionHasErrors([
            'delivery_name',
            'delivery_street',
            'delivery_postal_code',
            'delivery_city',
            'delivery_country',
        ]);

        $this->post(route('orders.store'), $this->orderPayload([
            'deliver_to_billing' => '0',
            'delivery_name' => 'Lager Berg',
            'delivery_street' => 'Industrieweg 4',
            'delivery_postal_code' => '10115',
            'delivery_city' => 'Berlin',
            'delivery_country' => 'Deutschland',
            'delivery_phone' => '030123456',
        ]))->assertRedirect(route('checkout'));

        $this->assertDatabaseHas(Order::class, [
            'email' => 'anna@example.com',
            'deliver_to_billing' => false,
            'delivery_city' => 'Berlin',
        ]);
    }

    public function test_an_empty_order_is_rejected(): void
    {
        $this->post(route('orders.store'), $this->orderPayload())
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount(Order::class, 0);
    }

    public function test_the_shop_copy_uses_the_sender_address_when_no_shop_email_is_set(): void
    {
        Mail::fake();
        config([
            'shop.company.email' => null,
            'mail.from.address' => 'admin@example.com',
        ]);

        $product = Product::factory()->create();
        $this->postJson(route('cart.store'), ['product_id' => $product->id])->assertOk();

        $this->post(route('orders.store'), $this->orderPayload())->assertRedirect();

        Mail::assertSent(OrderConfirmation::class, function (OrderConfirmation $mail): bool {
            return $mail->hasTo('admin@example.com') && $mail->forAdmin === true;
        });
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function orderPayload(array $overrides = []): array
    {
        return [
            'name' => 'Anna Berg',
            'email' => 'anna@example.com',
            'phone' => '01700000000',
            'street' => 'Hauptstraße 1',
            'postal_code' => '80331',
            'city' => 'München',
            'country' => 'Deutschland',
            'deliver_to_billing' => '1',
            'message' => 'Bitte vor der Lieferung anrufen.',
            ...$overrides,
        ];
    }
}
