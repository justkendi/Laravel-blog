<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::create([
            'title' => 'Small Silence',
            'content' => 'Sometimes the world feels too loud. In those moments, the quiet between thoughts feels like a gift—reminding me that stillness is also part of life.'
        ]);

        Post::create([
            'title' => 'The Walk Home',
            'content' => 'The streets I grew up on have changed. Yet, each corner feels like a memory waiting to be noticed. Home is less about walls, more about what they’ve held.'
        ]);

        Post::create([
            'title' => 'Notes I’ll Forget',
            'content' => 'I jot down half-thoughts in the margins of notebooks and phone apps. They rarely turn into anything, but the act of writing makes me feel alive in the moment.'
        ]);

        Post::create([
            'title' => 'Morning Ritual',
            'content' => 'Coffee, sunlight through the window, and a slow breath. It’s simple, but it grounds me before the world starts asking for pieces of me.'
        ]);

        Post::create([
            'title' => 'A Missed Call',
            'content' => 'I didn’t answer. Maybe it was nothing, maybe it was everything. Some moments we don’t get back, and that’s a kind of lesson too.'
        ]);
    }
}
