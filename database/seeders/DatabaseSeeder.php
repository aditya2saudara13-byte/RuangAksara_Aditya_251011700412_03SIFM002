<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'adit',
            'email' => 'adit@example.com',
            'password' => Hash::make('aditya123'),
        ]);

        // Aktifkan lagi baris di bawah ini hanya pada database KOSONG (fresh),
        // karena data buku sudah pernah di-seed sebelumnya.
        // $this->call([
        //     BookSeeder::class,
        // ]);
    }
}