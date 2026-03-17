<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class CreateAdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crear usuario admin
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('12345678')
        ]);

        // Obtener o crear rol admin
        $role = Role::firstOrCreate(['name' => 'admin']);

        // Obtener todos los permisos
        $permissions = Permission::all();

        // Asignar permisos al rol
        $role->syncPermissions($permissions);

        // Asignar rol al usuario
        $user->assignRole('admin');
    }
}