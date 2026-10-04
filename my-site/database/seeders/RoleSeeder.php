<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            Role::MODERATOR => 'Модератор',
            Role::READER => 'Читатель',
        ];

        foreach ($roles as $name => $title) {
            Role::updateOrCreate(['name' => $name], ['title' => $title]);
        }
    }
}
