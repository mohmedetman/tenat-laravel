<?php

namespace Modules\ModelParent\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Map\Helpers\PointHelper;
use Modules\ModelParent\Models\ModelParent;

class ModelParentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     */
    protected $model = ModelParent::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'id_number' => $this->faker->unique()->randomNumber(8, true),
            'location_title' => $this->faker->address,
            'location' => PointHelper::rawPoint(fake()->latitude(), fake()->longitude()),
            'current_location' => PointHelper::rawPoint(fake()->latitude(), fake()->longitude()),
        ];
    }
}

