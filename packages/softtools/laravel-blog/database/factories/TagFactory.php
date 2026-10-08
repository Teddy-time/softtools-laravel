<?php

namespace SoftTools\Blog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SoftTools\Blog\Models\Tag;

/**
 * @extends Factory<Tag>
 */
class TagFactory extends Factory
{
    protected $model = Tag::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->word(),
        ];
    }
}
