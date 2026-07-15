<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->where('key', 'company.name')->update([
            'value' => 'VG Import',
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('site_settings')->where('key', 'company.name')->update([
            'value' => 'ZonaClic Importadora',
            'updated_at' => now(),
        ]);
    }
};
