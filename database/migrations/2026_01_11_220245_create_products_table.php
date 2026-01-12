<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->decimal('base_price', 10, 2);
        $table->decimal('weight', 10, 2);
        $table->string('state', 2);
        $table->string('customer_type');
        $table->integer('quantity');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->decimal('base_price', 10, 2);
            $t->decimal('weight', 10, 2);
            $t->string('state', 2);
            $t->string('customer_type');
            $t->integer('quantity');
        });
    }
};
