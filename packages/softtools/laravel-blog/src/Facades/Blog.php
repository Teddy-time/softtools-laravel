<?php

namespace SoftTools\Blog\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \SoftTools\Blog\Blog
 */
class Blog extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \SoftTools\Blog\Blog::class;
    }
}
