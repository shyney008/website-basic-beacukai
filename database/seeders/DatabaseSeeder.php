<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'petugas@beacukai.go.id'],
            [
                'name' => 'Petugas Bea Cukai',
                'password' => Hash::make('beacukai123'),
            ]
        );
    }
}