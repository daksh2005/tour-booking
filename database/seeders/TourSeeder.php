<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tour;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        Tour::create([
            'name' => 'Manali Adventure',
            'description' => 'Enjoy the hills and snow of Himachal.',
            'location' => 'Manali',
            'price' => 5000,
        ]);

        Tour::create([
            'name' => 'Goa Beach Party',
            'description' => 'Sun, sand, and sea vibes.',
            'location' => 'Goa',
            'price' => 8000,
        ]);

        Tour::create([
            'name' => 'Jaipur Heritage',
            'description' => 'Explore forts and palaces.',
            'location' => 'Jaipur',
            'price' => 6000,
        ]);
    }
}

