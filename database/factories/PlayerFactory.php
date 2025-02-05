<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Enums\PlayerPosition;

class PlayerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $cases = PlayerPosition::cases();
        $case = array_rand($cases);

        return [
            'name' => $this->faker->name(),
            'position' => $cases[$case]->value
        ];
    }
}
