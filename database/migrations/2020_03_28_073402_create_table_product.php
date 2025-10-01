<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableProduct extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->text('title')->nullable();
            $table->integer('parent')->nullable();
            $table->text('slug')->nullable();
            $table->text('keyword')->nullable();
            $table->longText('description')->nullable();
            $table->longText('meta_description')->nullable();
            $table->longText('content')->nullable();
            $table->text('photo')->nullable();
            $table->integer('status')->nullable();
            $table->integer('user')->nullable();
            $table->text('source')->nullable();
            $table->text('link_demo')->nullable();
            $table->text('link_download')->nullable();
            $table->integer('price')->nullable();
            $table->integer('price_before')->nullable();
            $table->integer('sort')->nullable();
            $table->text('variant_color')->nullable();
            $table->text('variant_size')->nullable();
            $table->integer('stock')->nullable()->default(0);
            $table->integer('highlight')->nullable()->default(0);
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
        Schema::dropIfExists('product');
    }
}
