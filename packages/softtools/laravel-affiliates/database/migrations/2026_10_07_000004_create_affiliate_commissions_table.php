<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('affiliate_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('affiliate_id')->constrained('affiliates')->cascadeOnDelete();
            $table->foreignId('referral_id')->nullable()->constrained('affiliate_referrals')->nullOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('affiliate_commissions')->nullOnDelete();
            $table->string('type', 20)->default('sale');
            $table->string('provider', 30);
            // Order id for sales; a refund key for adjustments. Unique per provider.
            $table->string('reference');
            $table->string('order_id')->nullable();
            $table->bigInteger('sale_amount')->default(0);
            $table->bigInteger('refunded_amount')->default(0);
            $table->unsignedInteger('rate_bp');
            $table->bigInteger('commission_amount');
            $table->char('currency', 3);
            $table->string('status', 20)->index();
            $table->string('description')->nullable();
            // When the customer paid (sales) or the refund happened (adjustments).
            $table->timestamp('occurred_at')->nullable();
            $table->timestamp('available_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('reversed_at')->nullable();
            $table->unsignedBigInteger('payout_id')->nullable()->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['provider', 'reference']);
            $table->index(['affiliate_id', 'status']);
            $table->index(['status', 'available_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('affiliate_commissions');
    }
};
