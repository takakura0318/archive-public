<?php

namespace Database\Factories;

use App\Models\LineLoginChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LineLoginChannel>
 */
class LineLoginChannelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'channel_id' => 0,
            'name' => $this->faker->name(),
            'channel_secret' => 'REDACTED',
        ];
    }
}
