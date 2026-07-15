<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 160);
            $table->string('method', 10);
            $table->string('path', 500);
            $table->unsignedSmallInteger('status_code');
            $table->jsonb('metadata')->nullable();
            $table->timestamps();
            $table->index(['created_at', 'action']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE INDEX products_search_gin ON products USING gin (to_tsvector(\'simple\', coalesce(name, \'\') || \' \' || coalesce(model, \'\') || \' \' || coalesce(sku, \'\') || \' \' || coalesce(description, \'\')))');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS products_search_gin');
        }
        Schema::dropIfExists('audit_logs');
    }
};
