<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyUserSeeder extends Seeder
{
    /**
     * Seed 200 dummy pengguna dengan nama orang Indonesia.
     */
    public function run(): void
    {
        $faker = fake('id_ID');
        $password = Hash::make('password');
        $now = now();
        $rows = [];

        for ($i = 1; $i <= 200; $i++) {
            $name = $faker->name();
            $slug = Str::slug($name, '.');
            $email = "{$slug}.{$i}@perpustakaan.test";

            $rows[] = [
                'username' => $name,
                'email' => $email,
                'password' => $password,
                'role' => 'pengguna',
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach (array_chunk($rows, 50) as $chunk) {
            User::insertOrIgnore($chunk);
        }
    }
}
