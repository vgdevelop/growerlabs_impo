<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBordersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borders', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('template_id')->unsigned();

            $table->string('navigation_top')->default('black');
            $table->string('header')->default('black');
            $table->string('navigation_bottom')->default('black');
            $table->string('slides')->default('black');
            $table->string('notices')->default('black');
            $table->string('ticked')->default('black');
            $table->string('brands')->default('black');
            $table->string('better')->default('black');
            $table->string('footer')->default('black');
            $table->string('develop')->default('black');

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
        Schema::dropIfExists('borders');
    }
}
