<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTextsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('texts', function($table){
        $table->text('us_text')->nullable();
        $table->string('us_image')->nullable();
        $table->text('services_text')->nullable();
        $table->string('services_image')->nullable();
        $table->text('ubication_text')->nullable();
        $table->string('ubication_image')->nullable();
      });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
