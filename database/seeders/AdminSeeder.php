<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::updateOrCreate(
        ['email' => 'admin@ecoskin.com'],
        [
            'name' => 'Administrador',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'is_active' => true,
        ]
        );

        // Asegurar que el rol admin existe antes de asignar
        $admin->assignRole('admin');
    }
}
