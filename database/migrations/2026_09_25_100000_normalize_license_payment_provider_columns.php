<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->string('provider')->default('paddle')->after('max_activations');
            $table->string('provider_subscription_id')->nullable()->after('provider');
            $table->string('provider_transaction_id')->nullable()->after('provider_subscription_id');
        });

        DB::table('licenses')->update([
            'provider' => 'paddle',
            'provider_subscription_id' => DB::raw('paddle_subscription_id'),
            'provider_transaction_id' => DB::raw('paddle_transaction_id'),
        ]);

        Schema::table('licenses', function (Blueprint $table) {
            $table->dropIndex(['paddle_subscription_id']);
            $table->dropIndex(['paddle_transaction_id']);
            $table->dropColumn(['paddle_subscription_id', 'paddle_transaction_id']);

            $table->index(['provider', 'provider_subscription_id']);
            $table->index(['provider', 'provider_transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::table('licenses', function (Blueprint $table) {
            $table->string('paddle_subscription_id')->nullable()->after('max_activations');
            $table->string('paddle_transaction_id')->nullable()->after('paddle_subscription_id');
        });

        DB::table('licenses')->update([
            'paddle_subscription_id' => DB::raw('provider_subscription_id'),
            'paddle_transaction_id' => DB::raw('provider_transaction_id'),
        ]);

        Schema::table('licenses', function (Blueprint $table) {
            $table->dropIndex(['provider', 'provider_subscription_id']);
            $table->dropIndex(['provider', 'provider_transaction_id']);
            $table->dropColumn(['provider', 'provider_subscription_id', 'provider_transaction_id']);

            $table->index('paddle_subscription_id');
            $table->index('paddle_transaction_id');
        });
    }
};
