<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'program_id' => Program::inRandomOrder()->value('id') ?? Program::factory(),
            'reference_no' => 'ADM-'.now()->year.'-'.Str::upper(Str::random(6)),
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->lastName(),
            'last_name' => fake()->lastName(),
            'birth_date' => fake()->dateTimeBetween('-20 years', '-17 years'),
            'sex' => fake()->randomElement(['male', 'female']),
            'contact_number' => '09'.fake()->numerify('#########'),
            'address' => fake()->address(),
            'last_school_attended' => fake()->company().' High School',
            'general_average' => fake()->randomFloat(2, 78, 98),
            'status' => fake()->randomElement([
                'submitted',
                'under_review',
                'accepted',
                'rejected',
            ]),
            'submitted_at' => now()->subDays(rand(1, 30)),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'draft',
            'submitted_at' => null,
        ]);
    }
}
