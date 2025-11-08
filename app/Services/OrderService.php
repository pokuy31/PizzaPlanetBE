<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Pizza;
use App\Models\Topping;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;

class OrderService
{
    /**
     * Return orders with relations for resource formatting
     * @return Collection<int, \App\Models\Order>
     */
    public function list(): Collection
    {
        return Order::with('pizza', 'toppings')
            ->latest('id')
            ->get();
    }

    /**
     * Create an order from validated data and return the model (with relations loaded)
     * @param array<string,mixed> $validated
     * @return Order
     */
    public function create(array $validated): Order
    {
        $currency = 'GBP';

        // Load selected pizza (with toppings for non-custom)
        /** @var Pizza $selectedPizza */
        $selectedPizza = Pizza::with('toppings')
            ->where('slug', $validated['pizza_type'])
            ->firstOrFail();

        if ($validated['pizza_type'] === 'custom') {
            $toppings = $validated['toppings'] ?? [];
            $total = 10 + count($toppings); // £10 base + £1 per topping
        } else {
            $toppings = $selectedPizza->toppings->pluck('slug')->values()->all();
            $total = (int) $selectedPizza->price;
        }

        // Persist order
        $order = Order::create([
            'pizza_id' => $selectedPizza->id,
            'payment_method' => $validated['payment_method'],
            'total' => $total,
            'currency' => $currency,
            'name' => $validated['name'],
            'address' => $validated['address'],
            'contact_number' => $validated['contact_number'],
        ]);

        // Attach toppings
        if (! empty($toppings)) {
            $ids = Topping::whereIn('slug', $toppings)->pluck('id')->all();
            $order->toppings()->sync($ids);
        }

        // Mock payment processing
        Log::info('Mock payment processed', [
            'method' => $validated['payment_method'],
            'amount' => $total,
            'currency' => $currency,
        ]);

        return $order->load('pizza', 'toppings');
    }

    /**
     * Build menu options from DB for consistency with earlier behavior
     * @return array<string,array{price:int|null,toppings:array<int,string>}>
     */
    public function menuOptions(): array
    {
        $result = [];
        $pizzas = Pizza::with('toppings')->get();
        foreach ($pizzas as $pizza) {
            $result[$pizza->slug] = [
                'price' => $pizza->price,
                'toppings' => $pizza->toppings->pluck('slug')->values()->all(),
            ];
        }
        return $result;
    }
}
