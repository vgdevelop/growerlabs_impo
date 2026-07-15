<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sections', function (Blueprint $table) {
          $table->increments('id');
          $table->integer('template_id')->unsigned();
          $table->boolean('slides')->default(1);
          $table->boolean('notices')->default(1);
          $table->boolean('ticked')->default(1);
          $table->boolean('brands')->default(1);
          $table->boolean('better')->default(1);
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
        Schema::dropIfExists('sections');
    }
}
