<?php

namespace App\Swagger;

use OpenApi\Annotations as OA;

/**
 * @OA\Info(title="PizzaPlanet API", version="1.0.0", description="Pizza ordering API")
 * @OA\Server(url="/", description="Application base URL")
 *
 * @OA\Schema(
 *   schema="Order",
 *   type="object",
 *   @OA\Property(property="id", type="integer", example=1),
 *   @OA\Property(property="pizza_id", type="integer", example=2),
 *   @OA\Property(property="pizza_type", type="string", example="romana"),
 *   @OA\Property(property="toppings", type="array", @OA\Items(type="string"), example={"ham","olives","mushrooms"}),
 *   @OA\Property(property="payment_method", type="string", enum={"card","paypal"}),
 *   @OA\Property(property="total", type="integer", example=13),
 *   @OA\Property(property="currency", type="string", example="GBP"),
 *   @OA\Property(property="name", type="string", example="John Doe"),
 *   @OA\Property(property="address", type="string", example="1 High St, London"),
 *   @OA\Property(property="contact_number", type="string", example="07123456789"),
 *   @OA\Property(property="created_at", type="string", format="date-time")
 * )
 */
class OpenApi {}
