<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $admin = User::factory()->create([
            'name'  => 'Admin',
            'email' => 'admin@exemple.com',
        ]);
        $admin->assignRole('admin');


        $employeur = User::factory()->create([
            'name'  => 'Employeur',
            'email' => 'employeur@exemple.com',
        ]);
        $employeur->assignRole('employeur');


        $employe = User::factory()->create([
            'name'  => 'Employe',
            'email' => 'employe@exemple.com',
        ]);
        $employe->assignRole('employe');
    }
}
