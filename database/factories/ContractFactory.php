<?php

namespace Database\Factories;

use App\Models\Contract;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Contract>
 */
class ContractFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word().' Contract',
            'work_type' => 'WFO',
            'checkin_start' => '08:00',
            'checkin_end' => '08:15',
            'checkout_time' => '17:00',
        ];
    }
}
