<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StatusLogFactory extends Factory
{
    public function definition()
    {
        $statuses = ['Pending', 'In Transit', 'Delivered'];
        return [
            'status' => $this->faker->randomElement($statuses),
            'location' => $this->faker->city,
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}