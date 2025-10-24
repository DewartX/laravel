<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $roles = [
            [
                'name' => 'moderator',
                'description' => 'Модератор - полный доступ ко всем действиям'
            ],
            [
                'name' => 'reader', 
                'description' => 'Читатель - только просмотр и комментарии'
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}