<?php

namespace Database\Factories;

use App\Models\LinebotChannel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LinebotChannel>
 */
class LinebotChannelFactory extends Factory
{
    /**
     * @var string
     */
    protected $model = LinebotChannel::class;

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
            'access_token' => 'REDACTED',
        ];
    }
}
