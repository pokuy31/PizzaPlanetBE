<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderService;
use App\Http\Resources\OrderResource;
use App\Http\Resources\MenuResource;

use OpenApi\Annotations as OA;

/**
 * @OA\Tag(name="Menu", description="Menu endpoints")
 * @OA\Tag(name="Orders", description="Order endpoints")
 */
class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    /**
     * @OA\Get(
     *   path="/api/orders",

     *   summary="List orders",
     *   tags={"Orders"},
     *   @OA\Response(
     *     response=200,
     *     description="OK",
     *     @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Order"))
     *   )
     * )
     */
    public function index()
    {
        $orders = $this->orders->list();
        return OrderResource::collection($orders);
    }

    /**
     * @OA\Post(
     *   path="/api/orders",
     *   summary="Create a pizza order",
     *   tags={"Orders"},
     *   @OA\RequestBody(
     *     required=true,
     *     @OA\JsonContent(
     *       required={"pizza_type","payment_method","name","address","contact_number"},
     *       @OA\Property(property="pizza_type", type="string", enum={"margherita","romana","americana","mexicana","custom"}),
     *       @OA\Property(property="toppings", type="array", maxItems=4, @OA\Items(type="string")),
     *       @OA\Property(property="payment_method", type="string", enum={"card","paypal"}),
     *       @OA\Property(property="name", type="string", example="John Doe"),
     *       @OA\Property(property="address", type="string", example="1 High St, London"),
     *       @OA\Property(property="contact_number", type="string", example="07123456789")
     *     )
     *   ),
     *   @OA\Response(
     *     response=201,
     *     description="Order created",
     *     @OA\JsonContent(ref="#/components/schemas/Order")
     *   )
     * )
     */

    public function store(StoreOrderRequest $request)
    {
        $order = $this->orders->create($request->validated());
        return (new OrderResource($order))->response()->setStatusCode(201);
    }

    /**
     * @OA\Get(
     *   path="/api/menu",
     *   summary="List menu and pricing rules",
     *   tags={"Menu"},
     *   @OA\Response(response=200, description="OK")
     * )
     */

    public function menu()
    {
        $menu = $this->orders->menuOptions();
        return new MenuResource([
            'pizzas' => $menu,
            'rules' => [
                'currency' => 'GBP',
                'custom' => [
                    'base_price' => 10,
                    'topping_price' => 1,
                    'max_toppings' => 4,
                ],
                'payment_methods' => ['card', 'paypal'],
            ],
        ]);
    }
}
