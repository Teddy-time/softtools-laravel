<?php

namespace SoftTools\Blog\Tests;

use SoftTools\Blog\Support\Markdown;

class MarkdownTest extends TestCase
{
    private function render(string $markdown): string
    {
        return app(Markdown::class)->toHtml($markdown);
    }

    public function test_raw_html_and_unsafe_links_are_stripped(): void
    {
        $html = $this->render("<script>alert(1)</script>\n\n<b>bold</b> text\n\n[click](javascript:alert(1))");

        $this->assertStringNotContainsString('<script', $html);
        $this->assertStringNotContainsString('<b>', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }

    public function test_images_are_lazy_loaded(): void
    {
        $html = $this->render('![A cat](/storage/blog/cat.jpg)');

        $this->assertStringContainsString('loading="lazy"', $html);
        $this->assertStringContainsString('decoding="async"', $html);
        $this->assertStringContainsString('alt="A cat"', $html);
    }

    public function test_headings_get_ids_for_anchors(): void
    {
        $html = $this->render("## First section\n\n### Sub section");

        $this->assertStringContainsString('<h2 id="first-section">', $html);
        $this->assertStringContainsString('<h3 id="sub-section">', $html);
    }

    public function test_external_links_open_in_a_new_tab_and_internal_ones_do_not(): void
    {
        $html = $this->render('[out](https://other.example.org) and [in](https://example.test/pricing)');

        $this->assertMatchesRegularExpression('/<a [^>]*target="_blank"[^>]*href="https:\/\/other\.example\.org"/', $html);
        $this->assertStringContainsString('rel="noopener"', $html);
        $this->assertMatchesRegularExpression('/<a href="https:\/\/example\.test\/pricing">in<\/a>/', $html);
    }

    public function test_github_flavoured_tables_render(): void
    {
        $html = $this->render("| a | b |\n|---|---|\n| 1 | 2 |");

        $this->assertStringContainsString('<table>', $html);
    }
}
