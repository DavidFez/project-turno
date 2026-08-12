<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'nombre' => 'admin',
                'nombre_visible' => 'Administrador',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nombre' => 'colaborador',
                'nombre_visible' => 'Colaborador',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // insertOrIgnore evita duplicados si corres el seeder varias veces
        DB::table('roles')->insertOrIgnore($roles);
    }
}
