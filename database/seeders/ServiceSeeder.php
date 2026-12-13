<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Standard Cleaning',
                'description' => 'Regular upkeep for a fresh home: dusting, vacuuming, mopping, kitchen and bathrooms.',
            ],
            [
                'name' => 'Deep Cleaning',
                'description' => 'A thorough top-to-bottom clean, including appliances, grout, baseboards and hard-to-reach spots.',
            ],
            [
                'name' => 'Move-In/Move-Out Cleaning',
                'description' => 'Get an empty home spotless before you hand over the keys or unpack your first box.',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                ['description' => $service['description'], 'is_active' => true],
            );
        }
    }
}
