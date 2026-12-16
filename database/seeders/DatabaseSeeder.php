<?php

declare(strict_types=1);

namespace Database\Seeders;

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
        User::updateOrCreate(
            ['email' => 'admin@unama.ac.id'],
            [
                'name' => 'Panitia Admin UNAMA',
                'tournament_category' => 'futsal',
                'role' => 'admin',
                'password' => 'admin123',
            ],
        );
    }
}
