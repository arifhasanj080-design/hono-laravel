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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id');
            $table->integer('courier_id')->default(0);
            $table->float('order_total');
            $table->float('tax_total');
            $table->float('shipping_total');
            $table->string('order_status')->default('Pending');
            $table->string('order_date');
            $table->string('order_timestamp');
            $table->string('delivery_address');
            $table->string('delivery_date')->nullable();
            $table->string('delivery_timestamp')->nullable();
            $table->string('delivery_status')->default('Pending');
            $table->string('payment_method');
            $table->string('payment_amount')->default(0);
            $table->string('payment_date')->nullable();
            $table->string('payment_timestamp')->nullable();
            $table->string('payment_status')->default('Pending');
            $table->string('currency')->default('BDT');
            $table->string('transaction_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
