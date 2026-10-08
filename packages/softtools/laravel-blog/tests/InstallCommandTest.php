<?php

namespace SoftTools\Blog\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

class InstallCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Publishing writes into the Testbench skeleton app, shared by every test.
        $this->beforeApplicationDestroyed(function () {
            File::delete(config_path('blog.php'));
            File::deleteDirectory(public_path('vendor/blog'));
        });
    }

    public function test_publishes_config_and_stylesheet_and_asks_before_changing_anything(): void
    {
        File::delete(config_path('blog.php'));

        $this->artisan('blog:install')
            ->expectsConfirmation('Run pending database migrations now?', 'no')
            ->expectsConfirmation('Link public/storage so uploaded images are reachable?', 'no')
            ->expectsOutputToContain('standalone layout')
            ->doesntExpectOutputToContain('BlogPlugin::make()')
            ->assertSuccessful();

        $this->assertFileExists(config_path('blog.php'));
        $this->assertFileEquals(dirname(__DIR__).'/resources/dist/blog.css', public_path('vendor/blog/blog.css'));
    }

    public function test_keeps_an_existing_config_unless_forced(): void
    {
        File::put(config_path('blog.php'), '<?php return ["custom" => true];');

        $this->artisan('blog:install')
            ->expectsConfirmation('Run pending database migrations now?', 'no')
            ->expectsConfirmation('Link public/storage so uploaded images are reachable?', 'no')
            ->expectsOutputToContain('kept (use --force to overwrite)')
            ->assertSuccessful();

        $this->assertStringContainsString('custom', File::get(config_path('blog.php')));

        $this->artisan('blog:install', ['--force' => true])
            ->expectsConfirmation('Run pending database migrations now?', 'no')
            ->expectsConfirmation('Link public/storage so uploaded images are reachable?', 'no')
            ->assertSuccessful();

        $this->assertStringContainsString("'layout' =>", File::get(config_path('blog.php')));
    }

    public function test_runs_migrations_when_confirmed(): void
    {
        $this->artisan('blog:install')
            ->expectsConfirmation('Run pending database migrations now?', 'yes')
            ->expectsConfirmation('Link public/storage so uploaded images are reachable?', 'no')
            ->expectsOutputToContain('Nothing to migrate')
            ->assertSuccessful();
    }
}
