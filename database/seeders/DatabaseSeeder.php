<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /* Neccesary seeders */
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            PlanSeeder::class,
            PlanPriceSeeder::class,
            PlanFeatureSeeder::class,
        ]);

        /* Optional seeders */
        $this->call([
            UserSeeder::class,
        ]);
    }
}
