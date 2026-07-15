<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('contact_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 60)->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group', 60)->default('general')->index();
            $table->string('type', 30)->default('text');
            $table->timestamps();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 60)->nullable();
            $table->string('subject');
            $table->text('message');
            $table->string('status', 30)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        $defaults = [
            ['company.name', 'VG Import', 'company', 'text'],
            ['company.email', 'contacto@example.test', 'company', 'email'],
            ['company.phone', '', 'company', 'text'],
            ['company.address', 'Montevideo, Uruguay', 'company', 'text'],
            ['company.about', 'Importación y comercialización de tecnología, componentes, electrónica y audio.', 'company', 'textarea'],
            ['policies.shipping', 'Coordinamos cada envío después de confirmar el pedido. El costo y plazo dependen del destino.', 'policies', 'textarea'],
            ['policies.returns', 'Las devoluciones se coordinan con administración y requieren conservar el producto y sus accesorios.', 'policies', 'textarea'],
            ['policies.privacy', 'Los datos se utilizan exclusivamente para gestionar usuarios, pedidos y entregas.', 'policies', 'textarea'],
        ];

        foreach ($defaults as [$key, $value, $group, $type]) {
            DB::table('site_settings')->insert([
                'key' => $key,
                'value' => $value,
                'group' => $group,
                'type' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('providers');
    }
};
