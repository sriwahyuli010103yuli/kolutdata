<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Akun Super Admin BPS Kolaka Utara
        User::updateOrCreate(
            ['email' => 'admin@bpskolut.go.id'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('adminbps7408'),
            ]
        );

        $this->call([
            RumahBesarBpsSeeder::class,
        ]);
    }
}
