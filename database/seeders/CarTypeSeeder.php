<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CarType;

class CarTypeSeeder extends Seeder
{
    public function run()
    {
        $carTypes = [
            ['type' => 'SUV', 'key' => 'suv', 'image' => 'img/car-types/suv.jpg'],
            ['type' => 'Pickup', 'key' => 'pickup', 'image' => 'img/car-types/pickup.jpg'],
            ['type' => 'Minibus', 'key' => 'minibus', 'image' => 'img/car-types/minibus.jpg'],
            ['type' => 'Compact', 'key' => 'compact', 'image' => 'img/car-types/compact.jpg'],
            ['type' => 'Truck', 'key' => 'truck', 'image' => 'img/car-types/truck.jpg'],
            ['type' => 'Sedan', 'key' => 'sedan', 'image' => 'img/car-types/sedan.jpg'],
        ];

        foreach ($carTypes as $carType) {
            if (!CarType::where('key', $carType['key'])->exists()) {
                CarType::create($carType);
            }
        }
    }
}