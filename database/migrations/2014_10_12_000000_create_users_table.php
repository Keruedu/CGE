<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->integer('status')->nullable();
            $table->datetime('last_login')->nullable();
            $table->text('token_reset_pass')->nullable();
            $table->text('register_ip')->nullable();
            $table->text('register_device')->nullable();
            $table->datetime('created_at_token_reset_pass')->nullable();
            $table->integer('balance')->nullable()->default(0);
            $table->string('acc_vcb')->nullable();
            $table->string('acc_momo')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
