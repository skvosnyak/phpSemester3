<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            ModeratorSeeder::class,
        ]);

        $readers = User::factory()
            ->count(3)
            ->for(Role::where('name', Role::READER)->firstOrFail())
            ->create();

        Article::factory()->count(10)->create()->each(function (Article $article) use ($readers) {
            Comment::factory()
                ->count(rand(0, 4))
                ->for($article)
                ->sequence(fn () => ['user_id' => $readers->random()->id])
                ->create();
        });
    }
}
