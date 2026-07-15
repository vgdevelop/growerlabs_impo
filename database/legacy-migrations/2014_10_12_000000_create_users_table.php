<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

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
            $table->increments('id');
            $table->string('name', 32);
            $table->string('subname', 32);
            $table->string('email', 64)->unique();
            $table->string('password');
            $table->integer('ci');
            $table->integer('cellular');
            $table->integer('telephone');
            $table->string('state');
            $table->string('city');
            $table->string('address');
            $table->string('address2');
            $table->string('ship_preferernce');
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
