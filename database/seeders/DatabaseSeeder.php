<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (Service::exists()) {
            $this->command->warn('Database sudah berisi data, seeder dilewati.');

            return;
        }
        $this->call([
            UserSeeder::class,
            MasterDataSeeder::class,
        ]);

    }
}
