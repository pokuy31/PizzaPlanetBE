# PizzaPlanet API (Laravel 12 + Sail)

A simple pizza ordering API built with Laravel 12 and Laravel Sail. It supports preset pizzas and a custom pizza option with up to 4 toppings. Payments are mocked via logging.

-   Tech: PHP 8.2+, Laravel 12, Sail (Docker), MySQL
-   API style: REST with JSON responses using Laravel API Resources
-   Docs: OpenAPI (via L5-Swagger)
-   Tests: Feature tests validate core scenarios

---

## Quick start (with Sail)

Prerequisites: Docker Desktop installed and running.

```bash
cp .env.example .env
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate:fresh --seed
./vendor/bin/sail artisan test
```

API base URL: http://localhost
(All routes are prefixed with /api)

---

## Endpoints

-   GET /api/menu
    -   Returns pizzas and pricing rules.
-   GET /api/orders
    -   Lists orders (most recent first).
-   POST /api/orders
    -   Creates an order. Accepts preset pizza slugs or a custom pizza (with toppings).

Example request (custom pizza):

```json
{
    "pizza_type": "custom",
    "toppings": ["pepperoni", "onion"],
    "payment_method": "card",
    "name": "John Doe",
    "address": "1 High St, London",
    "contact_number": "07123456789"
}
```

Rules:

-   currency: GBP
-   preset pizzas have fixed price/toppings (seeded)
-   custom pizza: base £10 + £1 per topping, max 4 toppings
-   payment methods: card, paypal

---

## Architecture highlights

-   Validation: Form Request (`app/Http/Requests/StoreOrderRequest.php`)
    -   Validates `pizza_type`, `toppings` rules for custom, `payment_method`, and customer fields.
-   Business logic: Service (`app/Services/OrderService.php`)
    -   `list()` returns orders with relations loaded
    -   `create(array $validated)` computes totals, persists the order and toppings, and logs mock payments
    -   `menuOptions()` builds menu data from the DB
-   API Resources:
    -   `OrderResource` formats order responses
    -   `MenuResource` formats menu responses
    -   Resources are unwrapped globally (no top-level "data" key)
-   Controller: `app/Http/Controllers/OrderController.php`
    -   Constructor-injected `OrderService`
    -   Uses `OrderResource::collection(...)` and `new OrderResource(...)`
-   Database:
    -   Consolidated initial migration for `orders` to the final schema
    -   Relationships: `Order` belongsTo `Pizza`; `Order` belongsToMany `Topping`
    -   Seeder: `database/seeders/PizzaMenuSeeder.php`

---

## Database

Reset and seed:

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

---

## Testing

Run feature tests:

```bash
./vendor/bin/sail artisan test
```

Tests cover:

-   Menu endpoint returns pizzas and rules
-   Creating named and custom pizzas (including max toppings rule)
-   Persistence of orders
-   Listing orders

---

## OpenAPI / Swagger

L5-Swagger is included (dev). To generate docs:

```bash
./vendor/bin/sail artisan vendor:publish --provider="L5Swagger\\L5SwaggerServiceProvider" --tag=config --force
./vendor/bin/sail artisan l5-swagger:generate
```

Then visit (default):

-   http://localhost/api/documentation

---

## Project structure (selected)

```
app/
  Http/
    Controllers/OrderController.php
    Requests/StoreOrderRequest.php
    Resources/OrderResource.php
    Resources/MenuResource.php
  Services/OrderService.php
app/Models/
  Order.php, Pizza.php, Topping.php

database/
  migrations/2025_11_08_000400_create_orders_table.php
  seeders/PizzaMenuSeeder.php
```

---

## Notes

-   Currency is GBP throughout.
-   Payments are mocked via logs (see `storage/logs/laravel.log`).
-   API resources are unwrapped (no `data` key) via `JsonResource::withoutWrapping()`.
