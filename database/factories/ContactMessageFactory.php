<?php

namespace Database\Factories;

use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->optional()->phoneNumber(),
            'interest' => fake()->randomElement([
                'Fresh produce supply',
                'Livestock supply',
                'Agro-processing',
                'Outgrower partnership',
                'Farm visit',
                'Training & advisory',
            ]),
            'message' => fake()->paragraph(),
        ];
    }
}
