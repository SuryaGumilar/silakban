<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call(AdminAwalSeeder::class);
        // $this->call(PeternakSeeder::class);
        // $this->call([
        //     PetugasSeeder::class,
        // ]);
        $this->call(KelompokSeeder::class);
    }
}
