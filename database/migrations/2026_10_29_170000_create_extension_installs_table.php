<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extension_installs', function (Blueprint $table) {
            $table->id();
            $table->string('site_id', 64)->default('')->index();
            $table->string('device_id');
            $table->string('install_version')->nullable();
            $table->string('current_version')->nullable();
            $table->string('previous_version')->nullable();
            $table->string('uninstall_version')->nullable();
            $table->timestamp('installed_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('uninstalled_at')->nullable();
            $table->timestamps();

            $table->unique(['site_id', 'device_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extension_installs');
    }
};
