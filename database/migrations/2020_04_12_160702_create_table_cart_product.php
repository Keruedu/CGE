<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableCartProduct extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cart_product', function (Blueprint $table) {
            $table->id();
            $table->text('code')->nullable();
            $table->text('id_product')->nullable();
            $table->text('amount')->nullable();
            $table->text('price')->nullable();
            $table->text('price_before')->nullable();
            $table->integer('id_user')->nullable();
            $table->text('photo')->nullable();
            $table->text('title')->nullable();
            $table->text('variant_color')->nullable();
            $table->text('variant_size')->nullable();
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
        Schema::dropIfExists('cart_product');
    }
}
