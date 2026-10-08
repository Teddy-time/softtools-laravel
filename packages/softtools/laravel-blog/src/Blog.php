<?php

namespace SoftTools\Blog;

use Illuminate\Database\Eloquent\Model;

/**
 * Entry point for host apps: config helpers shared by the admin and the public pages.
 */
class Blog
{
    /**
     * @return class-string<Model>
     */
    public function userModel(): string
    {
        return config('blog.user_model')
            ?: config('auth.providers.users.model', 'App\\Models\\User');
    }

    public function disk(): string
    {
        return (string) config('blog.disk', 'public');
    }

    public function directory(string $sub = ''): string
    {
        return trim(config('blog.directory', 'blog').'/'.$sub, '/');
    }
}
