<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_uses_vg_import_identity(): void
    {
        Category::query()->firstOrCreate([
            'slug' => 'branding-test',
        ], [
            'name' => 'Branding Test',
            'active' => true,
        ]);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('VG Import')
            ->assertSee('VG IMPORT · LAB')
            ->assertSee('Tecnología · Componentes · Soluciones')
            ->assertDontSee('ZonaClic Importadora');
    }
}
