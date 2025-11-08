<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pizza_topping', function (Blueprint $table) {
            $table->foreignId('pizza_id')->constrained('pizzas')->cascadeOnDelete();
            $table->foreignId('topping_id')->constrained('toppings')->cascadeOnDelete();
            $table->primary(['pizza_id', 'topping_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pizza_topping');
    }
};

