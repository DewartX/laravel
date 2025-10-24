<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
{
    $this->call([
        RoleSeeder::class,
        ModeratorSeeder::class,
    ]);
    
    \App\Models\Article::factory(10)->create();
}
}