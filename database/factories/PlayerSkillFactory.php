<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Enums\PlayerSkill;

class PlayerSkillFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $cases = PlayerSkill::cases();
        $case = $this->faker->unique()->numberBetween(0, (count($cases) - 1));

        return [
            "skill" => $cases[$case]->value,
            "value" => $this->faker->numberBetween(10, 100)
        ];
    }
}
