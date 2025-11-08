<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('toppings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            // Price per topping in whole GBP units; default £1
            $table->integer('price')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('toppings');
    }
};

