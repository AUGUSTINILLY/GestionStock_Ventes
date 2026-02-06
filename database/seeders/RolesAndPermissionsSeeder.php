<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Permissions
        Permission::create(['name' => 'vendre']);
        Permission::create(['name' => 'gereUtilisateurs']);
        Permission::create(['name' => 'administrer']);
        

        // Rôles
        $admin = Role::create(['name' => 'admin']);
        $employeur = Role::create(['name' => 'employeur']);
        $employe = Role::create(['name' => 'employe']);

        // Attribution des permissions aux rôles
        $admin->givePermissionTo(Permission::all());

        $employeur->givePermissionTo([
            'administrer',
            'vendre'
        ]);

        $employe->givePermissionTo([
            'vendre'
        ]);

    }
}
