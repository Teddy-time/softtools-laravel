<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Gives the app's per-site tables a site_id, and moves rows the blog and
 * affiliates packages stored without a site onto the default site.
 */
return new class extends Migration
{
    /** @var list<string> */
    private const APP_TABLES = ['licenses', 'conversion_attributions'];

    /** @var list<string> */
    private const PACKAGE_TABLES = [
        'blog_authors', 'blog_categories', 'blog_tags', 'blog_posts',
        'affiliate_clicks', 'affiliate_referrals', 'affiliate_commissions',
    ];

    public function up(): void
    {
        $default = (string) config('sites.default', 'default');

        foreach (self::APP_TABLES as $name) {
            Schema::table($name, function (Blueprint $table) use ($default) {
                $table->string('site_id', 64)->default($default)->index()->after('id');
            });
        }

        foreach (self::PACKAGE_TABLES as $name) {
            if (Schema::hasColumn($name, 'site_id')) {
                DB::table($name)->where('site_id', '')->update(['site_id' => $default]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::APP_TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['site_id']);
                $table->dropColumn('site_id');
            });
        }
    }
};
