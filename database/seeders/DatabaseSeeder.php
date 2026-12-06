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
        User::updateOrCreate(
            ['email' => 'adit@example.com'],
            [
                'name'     => 'adit',
                'password' => Hash::make('aditya123'),
                'role'     => 'admin',
            ]
        );

        $this->call([
            AdminSeeder::class,
            CompanyProfileSeeder::class,
            BookSeeder::class,
        ]);
    }
}