<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class ModeratorSeeder extends Seeder
{
    public function run(): void
    {
        $moderator = User::updateOrCreate(
            ['email' => 'moderator@example.com'],
            ['name' => 'Модератор', 'password' => 'moderator'],
        );

        $moderator->role()->associate(Role::where('name', Role::MODERATOR)->firstOrFail());
        $moderator->save();
    }
}
