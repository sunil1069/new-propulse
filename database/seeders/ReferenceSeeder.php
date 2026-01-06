<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use DB;

class ReferenceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('countries')->insert([['name' => 'India'], ['name' => 'Uganda']]);

        DB::table('districts')->insert([
            ['name' => 'District 1', 'country_id' => 1],
            ['name' => 'District 2', 'country_id' => 2],
        ]);

        DB::table('ownership_types')->insert([
            ['name' => 'Mailo'],
            ['name' => 'Freehold'],
            ['name' => 'Leasehold'],
        ]);

        DB::table('property_types')->insert([
            ['name' => 'Residential'],
            ['name' => 'Commercial'],
            ['name' => 'Land'],
            ['name' => 'Other'],
        ]);

        DB::table('zonings')->insert([
            ['name' => 'Residential'],
            ['name' => 'Commercial'],
            ['name' => 'Mixed Use'],
            ['name' => 'Industrial'],
            ['name' => 'Other'],
        ]);

        DB::table('property_listing_types')->insert([
            ['name' => 'Sale'],
            ['name' => 'Rent'],
            ['name' => 'Lease'],
            ['name' => 'Joint Venture'],
        ]);

        DB::table('availability_statuses')->insert([
            ['name' => 'Off plan'],
            ['name' => 'Available'],
            ['name' => 'Sold'],
            ['name' => 'Under Offer'],
            ['name' => 'Shell'],
            ['name' => 'Complete'],
        ]);

        DB::table('amenities')->insert([
            ['name' => 'Pool'], ['name' => 'Garage'], ['name' => 'Gym'], ['name' => 'School'],
            ['name' => 'Daycare'], ['name' => 'Shopping mall'], ['name' => 'ATM'],
        ]);

        DB::table('utilities')->insert([
            ['name' => 'Electricity'], ['name' => 'Water'], ['name' => 'Internet'],
        ]);

        DB::table('additional_features')->insert([
            ['name' => 'Generator'], ['name' => 'Solar'], ['name' => 'CCTV'],
        ]);

        DB::table('commercial_types')->insert([
            ['name' => 'Office'], ['name' => 'Retail'], ['name' => 'Warehouse'], ['name' => 'Other'],
        ]);
    }
}
