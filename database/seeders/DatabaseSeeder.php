<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\MenuItem;
use App\Models\Section;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Employee::create([
            'name' => 'Admin',
            'role' => 'admin',
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $drinks = Section::create(['name' => 'Drinks']);
        $mains = Section::create(['name' => 'Mains']);
        $desserts = Section::create(['name' => 'Desserts']);

        MenuItem::create(['name' => 'Tea', 'price' => 5, 'section_id' => $drinks->id]);
        MenuItem::create(['name' => 'Coffee', 'price' => 8, 'section_id' => $drinks->id]);

        MenuItem::create(['name' => 'Burger', 'price' => 15, 'section_id' => $mains->id]);
        MenuItem::create(['name' => 'Grilled Chicken', 'price' => 22, 'section_id' => $mains->id]);

        MenuItem::create(['name' => 'Cheesecake', 'price' => 12, 'section_id' => $desserts->id]);
        MenuItem::create(['name' => 'Ice Cream', 'price' => 7, 'section_id' => $desserts->id]);
    }
}
