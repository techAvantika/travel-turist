<?php

namespace Database\Seeders;

use App\Models\ServiceInclusion;
use Illuminate\Database\Seeder;

class ServiceInclusionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        //delete all records;
        ServiceInclusion::truncate();
        
        //insert datain service inclusion:
        // ServiceInclusion::create([
        //     'name' => 'Free Pickup',
        //     'icon' => 'inc_icon1617263952_Fasttrack.png',
        //     'isActive' => 'Y',
        //     'isDeleted' => 'Y',
        // ]);
    }
}
