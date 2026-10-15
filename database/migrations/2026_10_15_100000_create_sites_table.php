<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sites', function (Blueprint $table) {
            $table->string('id', 64)->primary();
            $table->string('name');
            // Folder under resources/views/sites/ whose views override the shared ones.
            $table->string('theme', 64)->nullable();
            // Encrypted JSON of config overrides, e.g. {"app.name": "Brand B"}.
            $table->text('config')->nullable();
            $table->timestamps();
            // stancl/tenancy's virtual column for any other attributes.
            $table->json('data')->nullable();
        });

        Schema::create('domains', function (Blueprint $table) {
            $table->increments('id');
            $table->string('domain')->unique();
            $table->string('tenant_id', 64)->index();
            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('sites')->cascadeOnUpdate()->cascadeOnDelete();
        });

        $id = (string) config('sites.default', 'default');

        DB::table('sites')->insert([
            'id' => $id,
            'name' => (string) config('app.name', 'Default'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $host = parse_url((string) config('app.url'), PHP_URL_HOST);

        if (is_string($host) && $host !== '') {
            DB::table('domains')->insert([
                'domain' => strtolower($host),
                'tenant_id' => $id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
        Schema::dropIfExists('sites');
    }
};
