<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Idea;
use App\Models\Step;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
            ->has(
                Idea::factory(5)->has(Step::factory(3))
            )
            ->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        User::factory(9)
            ->has(
                Idea::factory(3)->has(Step::factory(4))
            )
            ->create();
    }
}
