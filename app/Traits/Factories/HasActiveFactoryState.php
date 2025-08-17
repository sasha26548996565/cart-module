<?php

namespace App\Traits\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 *
 * @method static |$this active()
 * @method static |$this inactive()
 * @method static |$this randomActive()
 *
 * @mixin Factory
 */
trait HasActiveFactoryState
{
    public function active(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }

    public function randomActive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => fake()->boolean(),
        ]);
    }
}
