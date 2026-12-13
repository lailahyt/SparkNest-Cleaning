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
                'image' => 'images/standard.webp',
            ],
            [
                'name' => 'Deep Cleaning',
                'description' => 'A thorough top-to-bottom clean, including appliances, grout, baseboards and hard-to-reach spots.',
                'image' => 'images/deep.webp',
            ],
            [
                'name' => 'Move-In/Move-Out Cleaning',
                'description' => 'Get an empty home spotless before you hand over the keys or unpack your first box.',
                'image' => 'images/move.webp',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                [
                    'description' => $service['description'],
                    'image' => $service['image'],
                    'is_active' => true,
                ],
            );
        }
    }
}
