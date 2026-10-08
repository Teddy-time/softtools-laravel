<?php

namespace SoftTools\Blog\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use SoftTools\Blog\Blog;

class SitemapController extends Controller
{
    public function __invoke(Blog $blog): Response
    {
        return response()
            ->view('blog::sitemap', ['urls' => $blog->sitemapUrls()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
