<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('homepage.services') as $sortOrder => $service) {
            Service::query()->firstOrCreate(
                ['name' => $service['name']],
                [
                    'description' => $service['description'],
                    'image_path' => '/images/service-placeholder.svg',
                    'sort_order' => $sortOrder,
                    'is_published' => true,
                ],
            );
        }
    }
}
