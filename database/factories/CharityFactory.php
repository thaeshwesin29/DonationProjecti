<?php

namespace Database\Factories;

use App\Models\RoleUser;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Charity>
 */
class CharityFactory extends Factory
{
    protected static int $cachedAdminId;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        static::$cachedAdminId ??= RoleUser::whereHas('role', function ($query) {
            $query->where('name', 'Admin');
        })->value('user_id');
        return [
            'approved_by' => static::$cachedAdminId,
            'name' => $this->faker->company,
            'status' => $this->faker->randomElement(['pending', 'approved', 'rejected', 'active', 'unactive']),
            'purpose' => $this->faker->text(200),
            'board_member' => $this->faker->numberBetween(1, 10),
            'established_date' => $this->faker->date(),
            'website_link' => $this->faker->url,
            'company_email' => $this->faker->unique()->safeEmail,
            'company_phone' => $this->faker->phoneNumber,
            'company_address' => $this->faker->address,
        ];
    }
}
