<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionTableSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Lista de permisos
        $permissions = [

            // permisos de roles
            'role-list',
            'role-create',
            'role-edit',
            'role-delete',

            // permisos de usuarios
            'user-list',
            'user-create',
            'user-edit',
            'user-delete',

            // permisos de clientes
            'client-list',
            'client-create',
            'client-edit',
            'client-delete',
        ];

        // Crear permisos
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Crear roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // Admin tiene todos los permisos
        $adminRole->syncPermissions(Permission::all());

        // Usuario normal solo puede ver clientes
        $userRole->syncPermissions([
            'client-list'
        ]);
    }
}