<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShipmentFactory extends Factory
{
    public function definition()
    {
        $statuses = ['Pending', 'In Transit', 'Delivered'];
        $status = $this->faker->randomElement($statuses);

        return [
            'tracking_number' => strtoupper('TRK' . $this->faker->bothify('###??') . $this->faker->randomNumber(4)),
            'sender_name' => $this->faker->name,
            'sender_address' => $this->faker->address,
            'receiver_name' => $this->faker->name,
            'receiver_address' => $this->faker->address,
            'destination_city' => $this->faker->city,
            'status' => $status,
            'created_at' => $this->faker->dateTimeBetween('-30 days', 'now'),
        ];
    }
}