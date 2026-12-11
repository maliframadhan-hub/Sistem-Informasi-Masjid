<?php

namespace Database\Seeders;

use App\Models\DonationCategory;
use Illuminate\Database\Seeder;

class DonationCategorySeeder extends Seeder
{
    public function run(): void
    {
        DonationCategory::firstOrCreate(
            ['slug' => 'infaq-umum'],
            [
                'name' => 'Infaq Umum',
                'description' => 'Infaq untuk kebutuhan umum masjid.',
            ]
        );
    }
}
