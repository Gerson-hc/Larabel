<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Asegurar que existan los 3 roles base
        DB::table('rol')->insertOrIgnore([
            ['id_rol' => 1, 'nombre' => 'administrador',      'descripcion' => 'Gestiona plazas, locales, productores y usuarios'],
            ['id_rol' => 2, 'nombre' => 'productor_vendedor', 'descripcion' => 'Gestiona sus productos, inventario y ventas'],
            ['id_rol' => 3, 'nombre' => 'cliente',            'descripcion' => 'Consulta el catálogo, compra y califica'],
        ]);

        // 2. Crear o actualizar usuario Administrador (id_rol = 1)
        User::updateOrCreate(
            ['correo' => 'admin@feriapp.com'],
            [
                'id_rol'          => 1,
                'nombres'         => 'Admin',
                'apellidos'       => 'FeriApp',
                'contrasena_hash' => Hash::make('Admin123*'),
                'telefono'        => '3000000001',
                'estado'          => 'activo',
            ]
        );

        // 3. Crear o actualizar usuario Vendedor (id_rol = 2)
        User::updateOrCreate(
            ['correo' => 'vendedor@feriapp.com'],
            [
                'id_rol'          => 2,
                'nombres'         => 'Carlos',
                'apellidos'       => 'Vendedor',
                'contrasena_hash' => Hash::make('Vendedor123*'),
                'telefono'        => '3000000002',
                'estado'          => 'activo',
            ]
        );

        // 4. Crear o actualizar usuario Cliente (id_rol = 3)
        User::updateOrCreate(
            ['correo' => 'cliente@feriapp.com'],
            [
                'id_rol'          => 3,
                'nombres'         => 'Laura',
                'apellidos'       => 'Cliente',
                'contrasena_hash' => Hash::make('Cliente123*'),
                'telefono'        => '3000000003',
                'estado'          => 'activo',
            ]
        );
    }
}