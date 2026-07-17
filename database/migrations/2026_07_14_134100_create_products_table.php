<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();


            // Relations

            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnDelete();


            $table->foreignId('brand_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();



            // Product Info

            $table->string('name');

            $table->string('slug')
                ->unique();


            $table->text('description')
                ->nullable();



            // Pricing

            $table->decimal('price', 10, 2);

            $table->decimal('sale_price', 10, 2)
                ->nullable();



            // Inventory

            $table->integer('stock')
                ->default(0);



            // Image

            $table->string('image')
                ->nullable();



            $table->boolean('status')
                ->default(true);



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
