<?php

namespace SoftTools\Blog\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SoftTools\Blog\Models\Author;

/**
 * @extends Factory<Author>
 */
class AuthorFactory extends Factory
{
    protected $model = Author::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'job_title' => fake()->jobTitle(),
            'bio' => fake()->paragraph(),
        ];
    }
}
