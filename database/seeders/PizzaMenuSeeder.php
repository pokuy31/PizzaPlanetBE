<?php

namespace Database\Seeders;

use App\Models\Pizza;
use App\Models\Topping;
use Illuminate\Database\Seeder;

class PizzaMenuSeeder extends Seeder
{
    public function run(): void
    {
        // Seed toppings
        $toppingSlugs = [
            'ham', 'olives', 'mushrooms',
            'bacon', 'mince', 'pepperoni',
            'spicy mince', 'onion', 'green pepper', 'jalapenos',
        ];

        $toppings = collect($toppingSlugs)->mapWithKeys(function ($slug) {
            return [$slug => Topping::firstOrCreate(['slug' => $slug], ['price' => 1])];
        });

        // Seed pizzas
        $pizzas = [
            'margherita' => [
                'price' => 10,
                'toppings' => [],
            ],
            'romana' => [
                'price' => 13,
                'toppings' => ['ham', 'olives', 'mushrooms'],
            ],
            'americana' => [
                'price' => 13,
                'toppings' => ['bacon', 'mince', 'pepperoni'],
            ],
            'mexicana' => [
                'price' => 15,
                'toppings' => ['spicy mince', 'onion', 'green pepper', 'jalapenos'],
            ],
            'custom' => [
                'price' => null,
                'toppings' => [],
            ],
        ];

        foreach ($pizzas as $slug => $data) {
            /** @var Pizza $pizza */
            $pizza = Pizza::firstOrCreate(['slug' => $slug], ['price' => $data['price']]);

            if (! empty($data['toppings'])) {
                $ids = collect($data['toppings'])->map(fn ($t) => $toppings[$t]->id)->all();
                $pizza->toppings()->sync($ids);
            } else {
                $pizza->toppings()->sync([]);
            }
        }
    }
}

