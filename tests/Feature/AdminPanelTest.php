<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_login_page_renders(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_non_admin_is_refused(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_admin_without_mfa_must_set_it_up(): void
    {
        $response = $this->actingAs(User::factory()->admin()->create())->get('/admin');

        $response->assertRedirect();
        $this->assertStringContainsString('multi-factor', (string) $response->headers->get('Location'));
    }

    public function test_admin_with_mfa_set_up_can_open_dashboard(): void
    {
        $this->actingAs(User::factory()->admin()->withMfa()->create())
            ->get('/admin')
            ->assertOk();
    }

    public function test_admin_create_command_creates_and_promotes(): void
    {
        $this->artisan('admin:create', ['email' => 'Boss@Example.com', '--password' => 'a-long-password-123'])
            ->assertSuccessful();

        $this->assertTrue(User::query()->where('email', 'boss@example.com')->value('is_admin'));

        $customer = User::factory()->create(['email' => 'customer@example.com']);
        $this->artisan('admin:create', ['email' => 'customer@example.com', '--password' => 'a-long-password-123'])
            ->assertSuccessful();

        $this->assertTrue($customer->fresh()->is_admin);
    }
}
