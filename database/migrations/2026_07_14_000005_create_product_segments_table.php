<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('product_segments', function (Blueprint $table) {
            $table->id(); $table->foreignId('subcategory_id')->constrained()->cascadeOnUpdate()->restrictOnDelete();
            $table->string('name'); $table->string('slug'); $table->text('description')->nullable();
            $table->unsignedInteger('position')->default(0); $table->boolean('active')->default(true)->index(); $table->timestamps();
            $table->unique(['subcategory_id','slug']); $table->index(['subcategory_id','active','position']);
        });
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('segment_id')->nullable()->after('subcategory_id')->constrained('product_segments')->cascadeOnUpdate()->nullOnDelete();
            $table->index(['segment_id','active']);
        });
    }
    public function down(): void { Schema::table('products', fn (Blueprint $table) => $table->dropConstrainedForeignId('segment_id')); Schema::dropIfExists('product_segments'); }
};
