<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_referrals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->cascadeOnDelete();
            $table->string('provider', 30);
            $table->string('customer_email');
            $table->string('customer_reference')->nullable();
            $table->string('subscription_id')->nullable();
            $table->unsignedInteger('rate_bp');
            $table->string('model', 30);
            $table->unsignedSmallInteger('recurring_months')->nullable();
            $table->timestamp('first_paid_at');
            $table->timestamps();

            $table->unique(['provider', 'subscription_id']);
            $table->index(['provider', 'customer_email']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_referrals');
    }
};
