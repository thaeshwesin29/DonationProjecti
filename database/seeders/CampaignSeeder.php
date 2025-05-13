<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\Campaign;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Campaign::factory(10)->create()->each(function ($campaign) {
            $count = rand(1, 3);
            $campaign->medias()->createMany(
                Media::factory($count)->make()->toArray()
            );
        });
    }
}
