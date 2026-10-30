<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('extension_installs', function (Blueprint $table) {
            $table->json('uninstall_reasons')->nullable()->after('uninstall_version');
            $table->text('uninstall_feedback')->nullable()->after('uninstall_reasons');
        });
    }

    public function down(): void
    {
        Schema::table('extension_installs', function (Blueprint $table) {
            $table->dropColumn(['uninstall_reasons', 'uninstall_feedback']);
        });
    }
};
