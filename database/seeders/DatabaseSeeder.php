<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\General\Settings\ApplicationSeeder;
use Database\Seeders\General\Settings\ModuleSeeder;
use Database\Seeders\General\Settings\SubModuleSeeder;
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
        $this->call([
            ModuleSeeder::class,
            SubModuleSeeder::class,
            ApplicationSeeder::class,
        ]);
    }
}
