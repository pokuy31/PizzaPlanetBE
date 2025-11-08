<?php

namespace App\Http\Requests;

use App\Models\Pizza;
use App\Models\Topping;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pizzaSlugs = Pizza::query()->pluck('slug')->all();
        $toppingSlugs = Topping::query()->pluck('slug')->all();

        return [
            'pizza_type' => ['required', 'string', Rule::in($pizzaSlugs)],
            'toppings' => ['array', 'max:4', 'required_if:pizza_type,custom'],
            'toppings.*' => ['string', Rule::in($toppingSlugs)],
            'payment_method' => ['required', 'string', Rule::in(['card', 'paypal'])],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'contact_number' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'toppings.required_if' => 'Toppings are required when ordering a custom pizza.',
        ];
    }
}
