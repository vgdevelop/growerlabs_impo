<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityOperationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_is_available(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_successful_admin_mutation_is_audited(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $token = 'security-audit-token';

        $this->withSession(['_token' => $token])->actingAs($admin)->put(route('admin.settings.update'), [
            '_token' => $token,
            'settings' => [],
        ])->assertStatus(302);

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $admin->id,
            'action' => 'admin.settings.update',
            'method' => 'PUT',
        ]);
    }

    public function test_admin_can_export_demo_orders_as_csv(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->get(route('admin.orders.export'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
    }

    public function test_checkout_uses_a_per_user_demo_rate_limit(): void
    {
        $route = app('router')->getRoutes()->getByName('checkout.store');

        $this->assertContains('throttle:checkout', $route->gatherMiddleware());
    }
}
