<?php

namespace Database\Seeders;

use App\Models\User;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            [
                'name'     => 'admin',
                'email'    => 'admin@app.com',
                'password' => '$2y$10$0lD34bfcf2jZl4fHH7SZvO6.KIo1alVG1/yQTcnFJfy/y0cA8oUg2'
            ],
            [
                'name'     => 'admin',
                'email'    => 'admin@app.com',
                'password' => '$2y$10$0lD34bfcf2jZl4fHH7SZvO6.KIo1alVG1/yQTcnFJfy/y0cA8oUg2'
            ]);

        $faker = Faker::create();

        $numClients = 10;
        $numDrivers = 5;
        $numOrders  = 100;

        $clients = [];
        $now     = now();
        for ($i = 0; $i < $numClients; $i++) {
            $clients[] = [
                'name'       => $faker->name,
                'phone'      => $faker->unique()->phoneNumber,
                'email'      => $faker->unique()->safeEmail,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('clients')->insert($clients);

        $drivers = [];
        for ($i = 0; $i < $numDrivers; $i++) {
            $drivers[] = [
                'name'             => $faker->name,
                'email'            => $faker->unique()->safeEmail,
                'active'           => true,
                'currentLatitude'  => $faker->latitude,
                'currentLongitude' => $faker->longitude,
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }
        DB::table('drivers')->insert($drivers);

        $clientIds = DB::table('clients')->pluck('id')->all();
        $driverIds = DB::table('drivers')->pluck('id')->all();

        $statuses = ['pending', 'in_transit', 'completed', 'cancelled'];

        // Create orders
        $orders = [];
        for ($i = 0; $i < $numOrders; $i++) {
            $pickupLat  = (float)$faker->latitude;
            $pickupLng  = (float)$faker->longitude;
            $dropoffLat = (float)$faker->latitude;
            $dropoffLng = (float)$faker->longitude;
            $status     = $faker->randomElement($statuses);
            if ($status != 'pending') {
                $driverId = $faker->randomElement($driverIds);
            } else {
                $driverId = null;
            }

            $orders[] = [
                'driver_id'        => $driverId,
                'client_id'        => $faker->randomElement($clientIds),
                'pickupLatitude'   => $pickupLat,
                'pickupLongitude'  => $pickupLng,
                'pickupLocation'   => $faker->address,
                'dropoffLatitude'  => $dropoffLat,
                'dropoffLongitude' => $dropoffLng,
                'dropoffLocation'  => $faker->address,
                'orderStatus'      => $status,
                'ip'               => $faker->ipv4,
                'created_at'       => $now,
                'updated_at'       => $now,
            ];
        }

        DB::table('orders')->insert($orders);
    }
}
