<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Records which site a click, referral or commission came from when one app
 * serves several sites (config('affiliates.site_id')). Affiliates and payouts
 * are shared by all sites. A single site leaves site_id empty.
 */
return new class extends Migration
{
    /** @var list<string> */
    private const TABLES = ['affiliate_clicks', 'affiliate_referrals', 'affiliate_commissions'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('site_id', 64)->default('')->index()->after('id');
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['site_id']);
                $table->dropColumn('site_id');
            });
        }
    }
};
