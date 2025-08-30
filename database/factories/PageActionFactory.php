<?php

namespace Database\Factories;

use App\Models\PageAction;
use App\Models\PageStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PageActionFactory extends Factory
{
    protected $model = PageAction::class;

    public function definition(): array
    {
        $page = PageStatus::factory()->create();
        $user = User::factory()->create();

        return [
            'page_id' => $page->id,
            'action' => $this->faker->randomElement(['activate', 'block', 'maintenance', 'construction', 'archive', 'deactivate']),
            'performed_by' => $user->id,
            'notes' => $this->faker->optional(0.7)->sentence(),
            'previous_data' => [
                'status' => 'active',
                'is_managed' => false,
                'blocked_at' => null,
                'blocked_by' => null
            ],
            'new_data' => [
                'status' => $this->faker->randomElement(['blocked', 'maintenance', 'construction', 'archived']),
                'is_managed' => true,
                'blocked_at' => now()->toDateTimeString(),
                'blocked_by' => $user->id
            ],
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Indicate that the action is activate.
     */
    public function activate(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'activate',
            'new_data' => array_merge($attributes['new_data'] ?? [], [
                'status' => 'active',
                'blocked_at' => null,
                'blocked_by' => null
            ])
        ]);
    }

    /**
     * Indicate that the action is block.
     */
    public function block(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'block',
            'new_data' => array_merge($attributes['new_data'] ?? [], [
                'status' => 'blocked'
            ])
        ]);
    }

    /**
     * Indicate that the action is maintenance.
     */
    public function maintenance(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'maintenance',
            'new_data' => array_merge($attributes['new_data'] ?? [], [
                'status' => 'maintenance'
            ])
        ]);
    }

    /**
     * Indicate that the action is construction.
     */
    public function construction(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'construction',
            'new_data' => array_merge($attributes['new_data'] ?? [], [
                'status' => 'construction'
            ])
        ]);
    }

    /**
     * Indicate that the action is archive.
     */
    public function archive(): static
    {
        return $this->state(fn (array $attributes) => [
            'action' => 'archive',
            'new_data' => array_merge($attributes['new_data'] ?? [], [
                'status' => 'archived'
            ])
        ]);
    }

    /**
     * Create action for specific page.
     */
    public function forPage(PageStatus $page): static
    {
        return $this->state(fn (array $attributes) => [
            'page_id' => $page->id,
        ]);
    }

    /**
     * Create action performed by specific user.
     */
    public function performedBy(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'performed_by' => $user->id,
        ]);
    }

    /**
     * Create action without performer (system action).
     */
    public function systemAction(): static
    {
        return $this->state(fn (array $attributes) => [
            'performed_by' => null,
        ]);
    }

    /**
     * Create action with notes.
     */
    public function withNotes(string $notes): static
    {
        return $this->state(fn (array $attributes) => [
            'notes' => $notes,
        ]);
    }
}