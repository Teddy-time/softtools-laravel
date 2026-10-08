<?php

namespace SoftTools\Blog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SoftTools\Blog\Models\Post;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        return [
            'title' => rtrim(fake()->unique()->sentence(5), '.'),
            'excerpt' => fake()->sentence(18),
            'body' => "## Introduction\n\n".fake()->paragraphs(3, true)."\n\n## Details\n\n".fake()->paragraphs(2, true),
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['published_at' => null]);
    }

    public function scheduled(): static
    {
        return $this->state(fn () => ['published_at' => now()->addWeek()]);
    }
}
