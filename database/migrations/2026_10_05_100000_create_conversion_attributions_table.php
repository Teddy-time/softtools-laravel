<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversion_attributions', function (Blueprint $table) {
            $table->id();
            $table->string('provider');
            $table->string('checkout_id');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('click_ids')->nullable();
            $table->json('cookies')->nullable();
            $table->text('landing_url')->nullable();
            $table->boolean('consent')->default(false);
            $table->timestamp('server_tracked_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'checkout_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversion_attributions');
    }
};
