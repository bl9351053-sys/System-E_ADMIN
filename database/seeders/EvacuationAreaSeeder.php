<?php

namespace Database\Seeders;

use App\Models\EvacuationArea;
use Illuminate\Database\Seeder;

class EvacuationAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            [
                'name' => 'Central Community Hall',
                'address' => '123 Main Street, Downtown',
                'latitude' => 14.5995,
                'longitude' => 120.9842,
                'capacity' => 500,
                'current_occupancy' => 120,
                'status' => 'available',
                'contact_person' => 'John Doe',
                'contact_number' => '+63 912 345 6789',
                'facilities' => 'Water, Food, Medical Kit',
            ],
            [
                'name' => 'Barangay Sports Complex',
                'address' => '456 Sports Ave, Makati',
                'latitude' => 14.5550,
                'longitude' => 121.0214,
                'capacity' => 800,
                'current_occupancy' => 250,
                'status' => 'available',
                'contact_person' => 'Maria Santos',
                'contact_number' => '+63 917 234 5678',
                'facilities' => 'Gym, Water, Food',
            ],
            [
                'name' => 'San Miguel High School',
                'address' => '789 Education Road, Quezon City',
                'latitude' => 14.6349,
                'longitude' => 121.0410,
                'capacity' => 1200,
                'current_occupancy' => 450,
                'status' => 'available',
                'contact_person' => 'Dr. Ramon Cruz',
                'contact_number' => '+63 919 876 5432',
                'facilities' => 'Classrooms, Cafeteria, Medical Room',
            ],
            [
                'name' => 'Riverside Park Pavilion',
                'address' => '321 River Lane, Pasig',
                'latitude' => 14.5744,
                'longitude' => 121.0778,
                'capacity' => 300,
                'current_occupancy' => 280,
                'status' => 'full',
                'contact_person' => 'Ana Garcia',
                'contact_number' => '+63 918 765 4321',
                'facilities' => 'Open Area, Water',
            ],
            [
                'name' => 'City Convention Center',
                'address' => '555 Convention Blvd, BGC',
                'latitude' => 14.5633,
                'longitude' => 121.0349,
                'capacity' => 2000,
                'current_occupancy' => 500,
                'status' => 'available',
                'contact_person' => 'Carlos Reyes',
                'contact_number' => '+63 920 654 3210',
                'facilities' => 'Auditorium, Multiple Halls, Kitchen, Bathrooms',
            ],
        ];

        foreach ($areas as $areaData) {
            $area = EvacuationArea::create($areaData);
            
            // Calculate scores
            $area->calculateCapacityScore();
            $area->calculateRiskScore();
            $area->calculateDistanceScore();
            $area->calculateFinalScore();
            $area->save();
        }
    }
}
