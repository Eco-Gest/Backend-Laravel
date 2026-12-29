<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

final class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'Augustin',
            'email' => 'augustin@ecogest.dev',
            'password' => Hash::make('Password:123'),
        ]);
        User::factory()->create([
            'username' => 'Eleonore',
            'email' => 'eleonore@ecogest.dev',
            'password' => Hash::make('Password:123'),
        ]);
    }
}
