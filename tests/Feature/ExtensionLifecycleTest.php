<?php

namespace Tests\Feature;

use App\Models\ExtensionInstall;
use App\Services\ExtensionLifecycleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExtensionLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private const DEVICE_ID = 'a1b2c3d4-e5f6-7890-abcd-ef1234567890';

    public function test_install_creates_a_device_row(): void
    {
        $response = $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ]);

        $response->assertOk()->assertExactJson(['ok' => true]);

        $this->assertDatabaseCount('extension_installs', 1);

        $row = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->first();
        $this->assertNotNull($row);
        $this->assertNotNull($row->installed_at);
        $this->assertNotNull($row->last_seen_at);
        $this->assertSame('2.7.2', $row->install_version);
        $this->assertSame('2.7.2', $row->current_version);
        $this->assertNull($row->uninstalled_at);
    }

    public function test_repeated_install_does_not_duplicate_lifetime(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.1',
        ])->assertOk();

        $original = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $installedAt = $original->installed_at->copy();

        $this->travel(1)->minute();

        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $this->assertDatabaseCount('extension_installs', 1);

        $row = $original->fresh();
        $this->assertTrue($installedAt->equalTo($row->installed_at));
        $this->assertSame('2.7.1', $row->install_version);
        $this->assertSame('2.7.2', $row->current_version);
        $this->assertTrue($row->last_seen_at->greaterThan($installedAt));
        $this->assertSame(1, app(ExtensionLifecycleService::class)->lifetimeInstalls());
    }

    public function test_update_sets_current_and_previous_version(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.1',
        ])->assertOk();

        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'update',
            'extension_version' => '2.7.2',
            'previous_version' => '2.7.1',
        ])->assertOk()->assertExactJson(['ok' => true]);

        $row = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $this->assertSame('2.7.2', $row->current_version);
        $this->assertSame('2.7.1', $row->previous_version);
        $this->assertNull($row->uninstalled_at);
    }

    public function test_ping_updates_last_seen_at(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $before = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $installedAt = $before->installed_at->copy();
        $lastSeen = $before->last_seen_at->copy();

        $this->travel(2)->hours();

        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'ping',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $row = $before->fresh();
        $this->assertTrue($installedAt->equalTo($row->installed_at));
        $this->assertTrue($row->last_seen_at->greaterThan($lastSeen));
        $this->assertSame('2.7.2', $row->current_version);
    }

    public function test_invalid_event_returns_422(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'clickstream',
            'extension_version' => '2.7.2',
        ])
            ->assertStatus(422)
            ->assertJson([
                'ok' => false,
                'error' => 'validation_error',
            ])
            ->assertJsonStructure(['message']);

        $this->assertDatabaseCount('extension_installs', 0);
    }

    public function test_missing_fields_return_422(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'event' => 'install',
        ])
            ->assertStatus(422)
            ->assertJson([
                'ok' => false,
                'error' => 'validation_error',
            ]);
    }

    public function test_uninstall_landing_page_marks_device_uninstalled(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $this->get('/extension/uninstall?device_id='.self::DEVICE_ID.'&version=2.7.2')
            ->assertOk()
            ->assertSee('Sorry to see you go', false)
            ->assertSee('Optional: why did you uninstall?', false);

        $row = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $this->assertNotNull($row->uninstalled_at);
        $this->assertSame('2.7.2', $row->uninstall_version);
        $this->assertNull($row->uninstall_reasons);
        $this->assertNull($row->uninstall_feedback);

        // Idempotent: second hit still one row; count does not require feedback.
        $this->get('/extension/uninstall?device_id='.self::DEVICE_ID.'&version=2.7.2')->assertOk();
        $this->assertDatabaseCount('extension_installs', 1);
        $this->assertSame(1, app(ExtensionLifecycleService::class)->uninstalls());
    }

    public function test_uninstall_feedback_saves_reasons_and_text(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $this->get('/extension/uninstall?device_id='.self::DEVICE_ID.'&version=2.7.2')->assertOk();

        $this->from(route('extension.uninstall', ['device_id' => self::DEVICE_ID]))
            ->followingRedirects()
            ->post(route('extension.uninstall.feedback'), [
                'device_id' => self::DEVICE_ID,
                'reasons' => ['not_useful', 'missing_features'],
                'feedback' => 'Folders were hard to find.',
            ])
            ->assertOk()
            ->assertSee('Thanks for the feedback', false);

        $row = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $this->assertNotNull($row->uninstalled_at);
        $this->assertSame(['not_useful', 'missing_features'], $row->uninstall_reasons);
        $this->assertSame('Folders were hard to find.', $row->uninstall_feedback);
        $this->assertSame(1, app(ExtensionLifecycleService::class)->uninstalls());
    }

    public function test_uninstall_feedback_rejects_invalid_reason_keys(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $this->get('/extension/uninstall?device_id='.self::DEVICE_ID)->assertOk();

        $this->from(route('extension.uninstall', ['device_id' => self::DEVICE_ID]))
            ->post(route('extension.uninstall.feedback'), [
                'device_id' => self::DEVICE_ID,
                'reasons' => ['not_useful', 'totally_fake'],
                'feedback' => null,
            ])
            ->assertSessionHasErrors('reasons.1');

        $row = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $this->assertNull($row->uninstall_reasons);
    }

    public function test_uninstall_feedback_requires_device_id(): void
    {
        $this->from(route('extension.uninstall'))
            ->post(route('extension.uninstall.feedback'), [
                'reasons' => ['temporary'],
                'feedback' => 'bye',
            ])
            ->assertSessionHasErrors('device_id');
    }

    public function test_active_7d_excludes_stale_installs_and_includes_new(): void
    {
        $lifecycle = app(ExtensionLifecycleService::class);

        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $this->assertSame(1, $lifecycle->activeWithinDays(7));

        ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->update([
            'last_seen_at' => now()->subMonths(3),
        ]);

        $this->assertSame(0, $lifecycle->activeWithinDays(7));
        $this->assertSame(1, $lifecycle->lifetimeInstalls());
    }

    public function test_reinstall_after_uninstall_clears_uninstall_marker(): void
    {
        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.1',
        ])->assertOk();

        $this->get('/extension/uninstall?device_id='.self::DEVICE_ID.'&version=2.7.1')->assertOk();

        $this->postJson('/api/v1/extension/lifecycle', [
            'device_id' => self::DEVICE_ID,
            'event' => 'install',
            'extension_version' => '2.7.2',
        ])->assertOk();

        $row = ExtensionInstall::query()->where('device_id', self::DEVICE_ID)->firstOrFail();
        $this->assertNull($row->uninstalled_at);
        $this->assertNull($row->uninstall_version);
        $this->assertNull($row->uninstall_reasons);
        $this->assertNull($row->uninstall_feedback);
        $this->assertSame(1, app(ExtensionLifecycleService::class)->lifetimeInstalls());
        $this->assertSame(1, app(ExtensionLifecycleService::class)->activeWithinDays(7));
    }
}
