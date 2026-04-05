<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \Modules\User\Models\User::factory()->count(10)->create();
    }
    
}
