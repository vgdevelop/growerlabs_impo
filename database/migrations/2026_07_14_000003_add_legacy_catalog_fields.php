<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id(); $table->string('name')->unique(); $table->string('logo_path')->nullable();
            $table->unsignedInteger('position')->default(0); $table->boolean('active')->default(true); $table->timestamps();
        });
        Schema::table('categories', function (Blueprint $table) {
            $table->unsignedInteger('position')->default(0)->after('active');
            $table->string('logo_path')->nullable()->after('description');
        });
        Schema::table('subcategories', function (Blueprint $table) {
            $table->unsignedInteger('position')->default(0)->after('active');
            $table->string('logo_path')->nullable()->after('description');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->after('subcategory_id')->constrained()->nullOnDelete();
            $table->string('model')->nullable()->after('name');
            $table->unsignedInteger('position')->default(0)->after('stock');
            $table->boolean('featured')->default(false)->index()->after('active');
            $table->boolean('on_home')->default(true)->index()->after('featured');
            $table->boolean('on_slides')->default(false)->index()->after('on_home');
            $table->text('slide_text')->nullable()->after('description');
        });
    }
    public function down(): void
    {
        Schema::table('products', fn(Blueprint $t) => $t->dropConstrainedForeignId('brand_id'));
        Schema::table('products', fn(Blueprint $t) => $t->dropColumn(['model','position','featured','on_home','on_slides','slide_text']));
        Schema::table('subcategories', fn(Blueprint $t) => $t->dropColumn(['position','logo_path']));
        Schema::table('categories', fn(Blueprint $t) => $t->dropColumn(['position','logo_path']));
        Schema::dropIfExists('brands');
    }
};
