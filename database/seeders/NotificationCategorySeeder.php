<?php

namespace Database\Seeders;

use App\Models\NotificationCategory;
use Illuminate\Database\Seeder;

class NotificationCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['key' => 'booking_request', 'name' => 'Booking Requests'],
            ['key' => 'booking_confirmed', 'name' => 'Booking Confirmed'],
            ['key' => 'booking_cancelled', 'name' => 'Booking Cancelled'],
            ['key' => 'payment_received', 'name' => 'Payments Received'],
            ['key' => 'payment_pending', 'name' => 'Payment Pending'],
        ];

        foreach ($categories as $category) {
            NotificationCategory::updateOrCreate(
                ['key' => $category['key']],
                ['name' => $category['name']]
            );
        }
    }
}
