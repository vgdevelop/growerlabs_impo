<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Product;
use App\Models\Provider;
use App\Models\Subcategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_login_and_registration_forms(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Ingresar');
        $this->get(route('register'))->assertOk()->assertSee('Crear cuenta');
    }

    public function test_existing_user_can_log_in(): void
    {
        $token = 'login-token';
        $user = User::factory()->create(['email' => 'login-'.uniqid().'@example.test', 'password' => 'una-clave-segura', 'is_admin' => true]);
        $this->withSession(['_token' => $token])->post(route('login'), [
            '_token' => $token, 'email' => $user->email, 'password' => 'una-clave-segura',
        ])->assertRedirect(route('catalog.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validation_is_translated_to_spanish(): void
    {
        $token = 'short-password-token';

        $this->withSession(['_token' => $token])->from(route('register'))->post(route('register'), [
            '_token' => $token,
            'name' => 'Usuario Demo',
            'email' => 'short-password-'.uniqid().'@example.test',
            'password' => 'corta',
            'password_confirmation' => 'corta',
        ])->assertRedirect(route('register'))->assertSessionHasErrors([
            'password' => 'El campo contraseña debe tener al menos 10 caracteres.',
        ]);
    }

    public function test_contact_form_and_catalog_pagination_render_professionally(): void
    {
        $this->get(route('pages.contact'))->assertOk()
            ->assertSee('Nombre completo')->assertSee('Correo electrónico')->assertSee('Enviar consulta');
        $this->get(route('catalog.index', ['page' => 2]))->assertOk()
            ->assertSee('Mostrando')->assertSee('artículos')->assertDontSee('pagination.previous');
    }

    public function test_demo_disclosures_and_immediate_admin_registration_are_visible(): void
    {
        $this->get(route('catalog.index'))->assertOk()
            ->assertSee('VG IMPORT · LAB')->assertSee('no se realizan ventas')
            ->assertSee('Explorar el panel');
        $this->get(route('register'))->assertOk()
            ->assertSee('Crear cuenta demo')->assertSee('no necesitas confirmar el correo')
            ->assertSee('No se realizan compras ni ventas reales');
    }

    public function test_admin_can_search_products_by_sku_and_filter_stock(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $suffix = uniqid();
        $category = Category::create(['name' => 'Componentes Test', 'slug' => "componentes-test-{$suffix}", 'active' => true]);
        $subcategory = Subcategory::create(['category_id' => $category->id, 'name' => 'Motherboards Test', 'slug' => "motherboards-test-{$suffix}", 'active' => true]);
        $brand = Brand::create(['name' => "ASUS Test {$suffix}", 'active' => true]);
        Product::create(['subcategory_id' => $subcategory->id, 'brand_id' => $brand->id, 'name' => 'ROG Strix Test', 'slug' => "rog-strix-{$suffix}", 'sku' => "MB-ASUS-{$suffix}", 'price' => 299, 'stock' => 3, 'active' => true]);
        Product::create(['subcategory_id' => $subcategory->id, 'name' => 'Producto diferente Test', 'slug' => "producto-diferente-{$suffix}", 'sku' => "OTHER-{$suffix}", 'price' => 99, 'stock' => 20, 'active' => true]);

        $this->actingAs($admin)->get(route('admin.products.index', ['q' => "MB-ASUS-{$suffix}"]))
            ->assertOk()->assertSee('ROG Strix Test')->assertDontSee('Producto diferente Test');
        $this->actingAs($admin)->get(route('admin.products.index', ['stock' => 'low']))
            ->assertOk()->assertSee('ROG Strix Test')->assertDontSee('Producto diferente Test');
    }

    public function test_admin_can_create_and_search_provider(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = 'business-token';
        $name = 'Tech Distribution '.uniqid();
        $this->withSession(['_token' => $token])->actingAs($admin)->post(route('admin.providers.store'), [
            '_token' => $token, 'name' => $name, 'contact_name' => 'María Pérez',
            'email' => 'ventas@techdistribution.test', 'phone' => '+598 2900 0000',
            'website' => 'https://example.com', 'address' => 'Montevideo', 'notes' => 'Mayorista', 'active' => '1',
        ])->assertRedirect(route('admin.providers.index'));

        $this->assertDatabaseHas('providers', ['name' => $name, 'active' => true]);
        $this->actingAs($admin)->get(route('admin.providers.index', ['q' => 'María']))->assertOk()->assertSee($name);
    }

    public function test_contact_form_creates_manageable_message(): void
    {
        $token = 'contact-token';
        $subject = 'Cotización '.uniqid();
        $this->withSession(['_token' => $token])->post(route('pages.contact.store'), [
            '_token' => $token, 'name' => 'Cliente Empresa', 'email' => 'compras@cliente.test', 'phone' => '099000000',
            'subject' => $subject, 'message' => 'Necesitamos veinte equipos para oficina.',
        ])->assertRedirect();

        $message = ContactMessage::firstOrFail();
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get(route('admin.messages.show', $message))->assertOk()->assertSee($subject);
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'status' => 'read']);
    }

    public function test_non_admin_cannot_access_business_operations(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $this->actingAs($user)->get(route('admin.providers.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.customers.index'))->assertForbidden();
    }
}
