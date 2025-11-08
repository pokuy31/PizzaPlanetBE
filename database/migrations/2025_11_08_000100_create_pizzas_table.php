<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pizzas', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            // Price in whole GBP units for simplicity; null for custom
            $table->integer('price')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pizzas');
    }
};

