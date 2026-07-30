<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. On supprime l'ancien compte s'il existe pour repartir sur une base ultra propre
        User::where('email', 'chef@eneam.bj')->delete();

        // 2. On recree le compte proprement
        User::create([
            'name'     => 'Chef de Département',
            'email'    => 'chef@eneam.bj',
            'password' => Hash::make('Admin1234'),
            'role'     => 'chef',
        ]);
    }
}