<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Department;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ----------------------------
        // Create default user
        // ----------------------------
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'), // Always hash passwords!
                'email_verified_at' => now(),
            ]
        );

        // ----------------------------
        // Create departments
        // ----------------------------
        $departments = [
            ['name' => 'Business Registration Department', 'description' => 'Handles business registrations and licenses'],
            ['name' => 'Health Services Department', 'description' => 'Manages health-related services and permits'],
            ['name' => 'Transportation Department', 'description' => 'Handles vehicle and transportation services'],
            ['name' => 'Housing Department', 'description' => 'Manages housing permits and registrations'],
        ];

        foreach ($departments as $department) {
            Department::firstOrCreate(['name' => $department['name']], $department);
        }

        // ----------------------------
        // Create service categories
        // ----------------------------
        $categories = [
            ['name' => 'Business Services', 'description' => 'Services for businesses and entrepreneurs', 'icon' => '🏢'],
            ['name' => 'Health & Safety', 'description' => 'Health permits and safety certifications', 'icon' => '🏥'],
            ['name' => 'Transportation', 'description' => 'Vehicle and transportation services', 'icon' => '🚗'],
            ['name' => 'Housing & Property', 'description' => 'Property registration and housing permits', 'icon' => '🏠'],
        ];

        foreach ($categories as $category) {
            ServiceCategory::firstOrCreate(['name' => $category['name']], $category);
        }

        // ----------------------------
        // Create sample services
        // ----------------------------
        $services = [
            [
                'name' => 'Business Registration',
                'description' => 'Register your new business with the government',
                'category_id' => 1,
                'department_id' => 1,
                'requirements' => ['Business name', 'Owner identification', 'Business address proof', 'Tax identification number'],
                'processing_time_days' => 5,
                'fee' => 100.00,
                'is_online' => true,
            ],
            [
                'name' => 'Health Permit',
                'description' => 'Obtain health permit for food establishments',
                'category_id' => 2,
                'department_id' => 2,
                'requirements' => ['Business license', 'Floor plan', 'Health inspection report', 'Employee health certificates'],
                'processing_time_days' => 7,
                'fee' => 75.00,
                'is_online' => true,
            ],
            [
                'name' => 'Vehicle Registration',
                'description' => 'Register your vehicle with the transportation department',
                'category_id' => 3,
                'department_id' => 3,
                'requirements' => ['Vehicle ownership proof', 'Insurance certificate', 'Emission test certificate', 'Identification documents'],
                'processing_time_days' => 3,
                'fee' => 50.00,
                'is_online' => true,
            ],
            [
                'name' => 'Building Permit',
                'description' => 'Apply for construction or renovation permits',
                'category_id' => 4,
                'department_id' => 4,
                'requirements' => ['Property deed', 'Architectural plans', 'Structural calculations', 'Site plan'],
                'processing_time_days' => 14,
                'fee' => 200.00,
                'is_online' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
