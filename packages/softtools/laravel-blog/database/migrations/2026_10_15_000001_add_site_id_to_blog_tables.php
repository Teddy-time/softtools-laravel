<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Lets one app serve several sites, each with its own blog (config('blog.site_id')).
 * A single site leaves site_id empty; slugs are unique per site.
 */
return new class extends Migration
{
    /** @var list<string> */
    private const TABLES = ['blog_authors', 'blog_categories', 'blog_tags', 'blog_posts'];

    public function up(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('site_id', 64)->default('')->after('id');
                $table->dropUnique(['slug']);
                $table->unique(['site_id', 'slug']);
            });
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropUnique(['site_id', 'slug']);
                $table->dropColumn('site_id');
                $table->unique('slug');
            });
        }
    }
};
