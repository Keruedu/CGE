<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoiceCartProduct extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_cart_product', function (Blueprint $table) {
            $table->id();
            $table->text('code')->nullable();
            $table->text('status')->nullable();
            $table->text('fullname')->nullable();
            $table->text('phone')->nullable();
            $table->text('address')->nullable();
            $table->text('email')->nullable();
            $table->text('total')->nullable();
            $table->text('note')->nullable();
            $table->integer('user')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoice_cart_product');
    }
}
