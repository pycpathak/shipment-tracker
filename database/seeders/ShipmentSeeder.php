<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shipment;
use App\Models\StatusLog;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        
        Shipment::factory()
            ->count(50)
            ->create()
            ->each(function (Shipment $shipment) {
                $logsCount = rand(2, 5);
                $points = [];

                $possible = ['Pending', 'In Transit', 'In Transit', 'Delivered']; // more chance for In Transit
                $time = $shipment->created_at;

                for ($i = 0; $i < $logsCount; $i++) {
                    $status = $possible[array_rand($possible)];
                    $time = $time->modify('+'.rand(1,4).' days');

                    StatusLog::create([
                        'shipment_id' => $shipment->id,
                        'status' => $status,
                        'location' => fake()->city(),
                        'created_at' => $time,
                    ]);
                }

        
                $last = $shipment->statusLogs()->latest('created_at')->first();
                if ($last) {
                    $shipment->update(['status' => $last->status]);
                }
            });
    }
}