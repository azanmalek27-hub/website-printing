<?php

namespace Database\Factories;

use App\Models\PageStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PageStatusFactory extends Factory
{
    protected $model = PageStatus::class;

    public function definition(): array
    {
        $title = $this->faker->words(3, true);
        $slug = \Illuminate\Support\Str::slug($title);

        return [
            'route_name' => 'pages.' . $slug,
            'page_url' => '/' . $slug,
            'page_title' => $title,
            'status' => $this->faker->randomElement(['active', 'blocked', 'maintenance', 'construction', 'archived']),
            'is_managed' => $this->faker->boolean(30), // 30% chance of being managed
            'message' => $this->faker->optional(0.7)->sentence(),
            'allowed_ips' => $this->faker->optional(0.3)->randomElements(['127.0.0.1', '192.168.1.1', '10.0.0.1'], 2),
            'allowed_roles' => $this->faker->optional(0.3)->randomElements(['admin', 'super-admin', 'moderator'], 2),
            'blocked_at' => null,
            'blocked_by' => null,
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Indicate that the page is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'blocked_at' => null,
            'blocked_by' => null,
        ]);
    }

    /**
     * Indicate that the page is blocked.
     */
    public function blocked(): static
    {
        return $this->state(function (array $attributes) {
            $user = User::factory()->create();
            return [
                'status' => 'blocked',
                'blocked_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
                'blocked_by' => $user->id,
            ];
        });
    }

    /**
     * Indicate that the page is under maintenance.
     */
    public function maintenance(): static
    {
        return $this->state(function (array $attributes) {
            $user = User::factory()->create();
            return [
                'status' => 'maintenance',
                'blocked_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
                'blocked_by' => $user->id,
                'message' => 'This page is currently under maintenance. Please check back later.',
            ];
        });
    }

    /**
     * Indicate that the page is under construction.
     */
    public function construction(): static
    {
        return $this->state(function (array $attributes) {
            $user = User::factory()->create();
            return [
                'status' => 'construction',
                'blocked_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
                'blocked_by' => $user->id,
                'message' => 'This page is under construction. Coming soon!',
            ];
        });
    }

    /**
     * Indicate that the page is archived.
     */
    public function archived(): static
    {
        return $this->state(function (array $attributes) {
            $user = User::factory()->create();
            return [
                'status' => 'archived',
                'blocked_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
                'blocked_by' => $user->id,
            ];
        });
    }

    /**
     * Indicate that the page is managed.
     */
    public function managed(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_managed' => true,
        ]);
    }

    /**
     * Indicate that the page is unmanaged.
     */
    public function unmanaged(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_managed' => false,
        ]);
    }

    /**
     * Create a page with specific route information.
     */
    public function withRoute(string $routeName, string $pageUrl, string $pageTitle): static
    {
        return $this->state(fn (array $attributes) => [
            'route_name' => $routeName,
            'page_url' => $pageUrl,
            'page_title' => $pageTitle,
        ]);
    }
}