<?php

namespace Database\Seeders;

use App\Models\Manager;
use App\Models\Lead;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $manager1 = Manager::create(['name' => 'John Doe']);
        $manager2 = Manager::create(['name' => 'Jane Smith']);

        Lead::create([
            'name' => 'Lead 1',
            'phone' => '+380501234567',
            'status' => 'new',
        ]);

        Lead::create([
            'name' => 'Lead 2',
            'phone' => '+380501234568',
            'status' => 'new',
        ]);
    }
}
