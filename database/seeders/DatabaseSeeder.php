<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Station;
use App\Models\Route;
use App\Models\Train;
use App\Models\Rake;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create(['name' => 'Admin User', 'email' => 'admin@railway.com', 'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Staff User', 'email' => 'staff@railway.com', 'password' => Hash::make('password'), 'role' => 'staff']);

        // Stations
        $stationsData = [
            ['name' => 'New Delhi', 'location' => 'Delhi', 'capacity' => 1200, 'status' => 'operational'],
            ['name' => 'Mumbai Central', 'location' => 'Mumbai', 'capacity' => 1500, 'status' => 'operational'],
            ['name' => 'Howrah Junction', 'location' => 'Kolkata', 'capacity' => 1000, 'status' => 'operational'],
            ['name' => 'Chennai Central', 'location' => 'Chennai', 'capacity' => 900, 'status' => 'maintenance'],
            ['name' => 'Bangalore City', 'location' => 'Bangalore', 'capacity' => 850, 'status' => 'operational'],
            ['name' => 'Ahmedabad Junction', 'location' => 'Gujarat', 'capacity' => 700, 'status' => 'operational'],
            ['name' => 'Pune Junction', 'location' => 'Maharashtra', 'capacity' => 600, 'status' => 'operational'],
            ['name' => 'Lucknow Charbagh', 'location' => 'Uttar Pradesh', 'capacity' => 500, 'status' => 'closed'],
            ['name' => 'Jaipur Junction', 'location' => 'Rajasthan', 'capacity' => 450, 'status' => 'operational'],
            ['name' => 'Guwahati Station', 'location' => 'Assam', 'capacity' => 400, 'status' => 'operational'],
        ];

        foreach ($stationsData as $data) {
            Station::create($data);
        }

        $s = Station::all();

        // Routes
        $routesData = [
            ['origin_station_id' => $s[0]->id, 'destination_station_id' => $s[1]->id, 'distance' => 1400.00, 'estimated_duration' => '16h 30m'],
            ['origin_station_id' => $s[1]->id, 'destination_station_id' => $s[2]->id, 'distance' => 1900.00, 'estimated_duration' => '24h 00m'],
            ['origin_station_id' => $s[0]->id, 'destination_station_id' => $s[4]->id, 'distance' => 2100.00, 'estimated_duration' => '28h 15m'],
            ['origin_station_id' => $s[4]->id, 'destination_station_id' => $s[3]->id, 'distance' => 350.00, 'estimated_duration' => '5h 45m'],
            ['origin_station_id' => $s[5]->id, 'destination_station_id' => $s[0]->id, 'distance' => 950.00, 'estimated_duration' => '12h 20m'],
        ];

        foreach ($routesData as $data) {
            Route::create($data);
        }

        $r = Route::all();

        // Trains
        $trainsData = [
            ['train_number' => '12951', 'route_id' => $r[0]->id, 'driver_name' => 'Rajesh Kumar', 'capacity' => 1200, 'status' => 'running'],
            ['train_number' => '12137', 'route_id' => $r[1]->id, 'driver_name' => 'Suresh Singh', 'capacity' => 1000, 'status' => 'delayed'],
            ['train_number' => '22691', 'route_id' => $r[2]->id, 'driver_name' => 'Amit Verma', 'capacity' => 1100, 'status' => 'stopped'],
            ['train_number' => '12609', 'route_id' => $r[3]->id, 'driver_name' => 'Prakash Raj', 'capacity' => 800, 'status' => 'maintenance'],
            ['train_number' => '12957', 'route_id' => $r[4]->id, 'driver_name' => 'Deepak Jha', 'capacity' => 950, 'status' => 'running'],
        ];

        foreach ($trainsData as $data) {
            Train::create($data);
        }

        // Rakes
        for ($i = 1; $i <= 15; $i++) {
            Rake::create([
                'rake_number' => 'RK' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'wagon_count' => rand(18, 24),
                'maintenance_status' => $i % 5 == 0 ? 'needed' : 'good',
                'current_location_id' => $s[rand(0, 9)]->id,
                'is_available' => $i % 4 != 0,
            ]);
        }

        // Notifications
        Notification::create(['title' => 'System Alert', 'message' => 'Train 12137 is delayed by 45 minutes.', 'type' => 'danger']);
        Notification::create(['title' => 'Maintenance Alert', 'message' => 'Chennai Central station capacity reduced due to maintenance.', 'type' => 'warning']);
        Notification::create(['title' => 'New Rake Added', 'message' => 'Rake RK015 has been added to the inventory.', 'type' => 'info']);
    }
}
