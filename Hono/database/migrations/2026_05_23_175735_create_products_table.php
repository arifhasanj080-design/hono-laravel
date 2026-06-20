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
            $table->foreignId('category_id')->constrained();
            $table->foreignId('brand_id')->constrained();
            $table->string('product_name');
            $table->decimal('selling_price',10,2);
            $table->decimal('regular_price',10,2);
            $table->integer('product_stock');
            $table->string('product_slug')->unique();
            $table->string('product_sku')->unique();
            $table->text('meta_keyword')->nullable();
            $table->decimal('product_weight',8,2);
            $table->decimal('product_length',8,2);
            $table->decimal('product_width',8,2);
            $table->decimal('product_height',8,2);
            $table->string('material')->nullable();
            $table->string('product_warranty');
            $table->text('short_description');
            $table->longText('long_description');
            $table->text('image');
            $table->tinyInteger('status');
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
