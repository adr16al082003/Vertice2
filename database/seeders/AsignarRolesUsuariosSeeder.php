<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class AsignarRolesUsuariosSeeder extends Seeder
{
    public function run()
    {
        // Asignar rol admin al usuario con ID 1
        $admin = User::find(1);
        if ($admin && !$admin->hasRole('admin')) {
            $admin->assignRole('admin');
            $this->command->info('Rol admin asignado al usuario ID 1');
        }

    }
}