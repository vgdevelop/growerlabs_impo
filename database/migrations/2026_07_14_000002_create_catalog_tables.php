<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('slug')->unique();
            $table->text('description')->nullable(); $table->boolean('active')->default(true)->index(); $table->timestamps();
        });
        Schema::create('subcategories', function (Blueprint $table) {
            $table->id(); $table->foreignId('category_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name'); $table->string('slug'); $table->text('description')->nullable();
            $table->boolean('active')->default(true)->index(); $table->timestamps();
            $table->unique(['category_id', 'slug']);
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id(); $table->foreignId('subcategory_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name'); $table->string('slug')->unique(); $table->string('sku')->nullable()->unique();
            $table->text('description')->nullable(); $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('stock')->default(0); $table->string('image_path')->nullable();
            $table->boolean('active')->default(true)->index(); $table->timestamps();
            $table->index(['subcategory_id', 'active']);
        });
    }
    public function down(): void { Schema::dropIfExists('products'); Schema::dropIfExists('subcategories'); Schema::dropIfExists('categories'); }
};
