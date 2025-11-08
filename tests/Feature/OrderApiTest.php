<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use App\Models\Pizza;

use Tests\TestCase;

class OrderApiTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_menu_endpoint_lists_pizzas_and_rules(): void
    {
        $response = $this->getJson('/api/menu');

        $response->assertOk()
            ->assertJsonPath('pizzas.margherita.price', 10)
            ->assertJsonPath('pizzas.romana.toppings', ['ham', 'olives', 'mushrooms'])
            ->assertJsonPath('rules.custom.max_toppings', 4)
            ->assertJsonPath('rules.payment_methods', ['card', 'paypal']);
    }


    public function test_can_create_named_pizza_order(): void
    {
        Log::spy();

        $response = $this->postJson('/api/orders', [
            'pizza_type' => 'romana',
            'payment_method' => 'card',
            'name' => 'John Doe',
            'address' => '1 High St, London',
            'contact_number' => '07123456789',
        ]);

        $response->assertCreated()
            ->assertJsonPath('pizza_type', 'romana')
            ->assertJsonPath('toppings', ['ham', 'olives', 'mushrooms'])
            ->assertJsonPath('total', 13)
            ->assertJsonPath('currency', 'GBP');

        Log::shouldHaveReceived('info')->once();
    }

    public function test_can_create_custom_pizza_with_up_to_four_toppings(): void
    {
        $response = $this->postJson('/api/orders', [
            'pizza_type' => 'custom',
            'toppings' => ['ham', 'onion', 'jalapenos'],
            'payment_method' => 'paypal',
            'name' => 'Jane Smith',
            'address' => '2 Main Rd, Leeds',
            'contact_number' => '+447700900123',
        ]);

        $response->assertCreated()
            ->assertJsonPath('pizza_type', 'custom')
            ->assertJsonPath('toppings', ['ham', 'onion', 'jalapenos'])
            ->assertJsonPath('total', 13)
            ->assertJsonPath('currency', 'GBP');
    }

    public function test_custom_pizza_cannot_have_more_than_four_toppings(): void
    {
        $response = $this->postJson('/api/orders', [
            'pizza_type' => 'custom',
            'toppings' => ['ham', 'onion', 'jalapenos', 'mince', 'pepperoni'],
            'payment_method' => 'card',
            'name' => 'Max Tester',
            'address' => '3 Test Ave, Bristol',
            'contact_number' => '01234567890',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['toppings']);
    }

    public function test_order_is_persisted_in_database(): void
    {
        $response = $this->postJson('/api/orders', [
            'pizza_type' => 'romana',
            'payment_method' => 'card',
            'name' => 'DB Check',
            'address' => '4 DB Lane',
            'contact_number' => '07000000000',
        ])->assertCreated();

        $id = $response->json('id');
        $pizzaId = Pizza::where('slug', 'romana')->value('id');
        $this->assertDatabaseHas('orders', [
            'id' => $id,
            'pizza_id' => $pizzaId,
            'payment_method' => 'card',
            'total' => 13,
            'currency' => 'GBP',
            'name' => 'DB Check',
            'address' => '4 DB Lane',
            'contact_number' => '07000000000',
        ]);

        // toppings pivot saved (Romana has 3 toppings)
        $this->assertDatabaseCount('order_topping', 3);
    }

    public function test_can_list_orders(): void
    {
        // create an order
        $res = $this->postJson('/api/orders', [
            'pizza_type' => 'romana',
            'payment_method' => 'card',
            'name' => 'Lister',
            'address' => '5 List St',
            'contact_number' => '07001112222',
        ])->assertCreated();

        $id = $res->json('id');

        // list orders
        $list = $this->getJson('/api/orders')
            ->assertOk()
            ->assertJsonFragment([
                'id' => $id,
                'pizza_type' => 'romana',
                'total' => 13,
                'currency' => 'GBP',
            ])
            ->json();

        $this->assertIsArray($list);
        $this->assertNotEmpty($list);
    }
}
