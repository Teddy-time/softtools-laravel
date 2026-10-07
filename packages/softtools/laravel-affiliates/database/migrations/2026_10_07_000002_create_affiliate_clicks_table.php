<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->cascadeOnDelete();
            $table->string('visitor_hash', 64);
            $table->string('landing_url', 2000)->nullable();
            $table->string('referrer', 2000)->nullable();
            $table->string('user_agent', 1000)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['affiliate_id', 'visitor_hash', 'created_at']);
            $table->index(['affiliate_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_clicks');
    }
};
