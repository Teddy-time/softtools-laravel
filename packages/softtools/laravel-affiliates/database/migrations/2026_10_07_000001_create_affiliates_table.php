<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->string('code', 64)->unique();
            $table->string('status', 20)->default('pending')->index();
            $table->unsignedInteger('rate_bp');
            $table->string('model', 30);
            $table->unsignedSmallInteger('recurring_months')->nullable();
            $table->string('website')->nullable();
            $table->text('promotion_plan')->nullable();
            $table->string('payout_method', 30)->nullable();
            $table->text('payout_details')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('affiliate_password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_password_reset_tokens');
        Schema::dropIfExists('affiliates');
    }
};
