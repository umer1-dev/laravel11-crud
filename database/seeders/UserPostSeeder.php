<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;

class UserPostSeeder extends Seeder
{
    public function run()
    {
        User::factory(5)->create()->each(function($user) {
            Post::factory(3)->create(['user_id' => $user->id]);
        });
    }
}
