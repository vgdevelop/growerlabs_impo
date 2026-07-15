<?php
namespace Tests\Feature;
use App\Models\Category; use App\Models\ProductSegment; use App\Models\Subcategory; use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase; use Tests\TestCase;
class ShopManagementTest extends TestCase {
    use RefreshDatabase;
    public function test_guest_is_redirected_from_admin(): void { $this->get('/admin')->assertRedirect('/login'); }
    public function test_regular_user_cannot_access_admin(): void { $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden(); }
    public function test_admin_can_create_three_level_catalog_hierarchy(): void {
        $admin=User::factory()->create(['is_admin'=>true]);
        $this->withSession(['_token'=>'testing-token'])->actingAs($admin)->post('/admin/categories',['_token'=>'testing-token','name'=>'Hardware de prueba','active'=>'1'])->assertRedirect();
        $category=Category::where('slug','hardware-de-prueba')->firstOrFail();
        $this->actingAs($admin)->post('/admin/subcategories',['_token'=>'testing-token','category_id'=>$category->id,'name'=>'Motherboards de prueba','active'=>'1'])->assertRedirect();
        $subcategory=Subcategory::where('category_id',$category->id)->where('slug','motherboards-de-prueba')->firstOrFail();
        $this->actingAs($admin)->post('/admin/segments',['_token'=>'testing-token','subcategory_id'=>$subcategory->id,'name'=>'AMD de prueba','active'=>'1'])->assertRedirect();
        $segment=ProductSegment::where('subcategory_id',$subcategory->id)->where('slug','amd-de-prueba')->firstOrFail();
        $this->actingAs($admin)->post('/admin/products',['_token'=>'testing-token','subcategory_id'=>$subcategory->id,'segment_id'=>$segment->id,'name'=>'Equipo de prueba jerárquico','price'=>'1250.50','stock'=>'3','active'=>'1'])->assertRedirect();
        $this->assertDatabaseHas('products',['name'=>'Equipo de prueba jerárquico','segment_id'=>$segment->id,'stock'=>3,'active'=>true]);
    }
    public function test_registration_authenticates_without_email_verification(): void { $this->withSession(['_token'=>'testing-token'])->post('/registro',['_token'=>'testing-token','name'=>'Cliente','email'=>'cliente@example.test','password'=>'una-clave-segura','password_confirmation'=>'una-clave-segura'])->assertRedirect('/'); $this->assertAuthenticated(); $this->assertDatabaseHas('users',['email'=>'cliente@example.test']); }
}
