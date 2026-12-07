<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Resetear cache de roles y permisos
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permisos = [
            // Permisos de admin
            'ver admin',
            'crear admin',
            'editar admin',
            'eliminar admin',
            
            // Permisos de producción
            'ver produccion',
            'crear produccion',
            'editar produccion',
            
            // Permisos de tarea
            'ver tarea',
            'cambiar estado tarea',

            // Permisos Certificate
            'ver certificate',
            'crear certificate',
            'editar certificate',

            // Permisos Chamba
            'ver chamba',
            'crear chamba',
            'editar chamba',

            // Permisos emprender
            'ver emprender',
            'crear emprender',
            'editar emprender',

            // Permisos Oficio
            'ver oficio',
            'crear oficio',
            'editar oficio',

            //permisos adminPr
            'ver adminPr',
            'show adminPr',
            'editar adminPr',
            'eliminar adminPr',

            //permisos adminCe
            'ver adminCe',
            'show adminCe',
            'editar adminCe',
            'eliminar adminCe',

            //permisos adminCh
            'ver adminCh',
            'show adminCh',
            'editar adminCh',
            'eliminar adminCh',

            //permisos adminEm
            'ver adminEm',
            'show adminEm',
            'editar adminEm',
            'eliminar adminEm',

            //permisos adminOf
            'ver adminOf',
            'show adminOf',
            'editar adminOf',
            'eliminar adminOf',

            //permisos adminGe
            'ver adminGe',
            'show adminGe',
            'editar adminGe',
            'eliminar adminGe',

            // permisos reportes
            'ver reporte',

            // permisos reportes Gerencia
            'ver reportes',

            //permiso proyecto
            'ver costos',
            'show costos',

            //permiso cv
            'ver cv',
            'show cv',

            //trabajos documentos
            'ver documentos',
            'show documentos',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate(['name' => $permiso]);
        }

        // Crear roles
        $rolAdmin = Role::firstOrCreate(['name' => 'admin']);
        $rolResponsableEstadal = Role::firstOrCreate(['name' => 'responsable_estadal']);

        // Asignar permisos al rol admin
        $rolAdmin->givePermissionTo([
            'ver admin',
            'crear admin',
            'editar admin',
            'eliminar admin',
            'ver produccion',
            'crear produccion',
            'editar produccion',
            'ver tarea',
            'cambiar estado tarea',
            'ver certificate',
            'crear certificate',
            'editar certificate',
            'ver chamba',
            'crear chamba',
            'editar chamba',
            'ver emprender',
            'crear emprender',
            'editar emprender',
            'ver oficio',
            'crear oficio',
            'editar oficio',
            'ver adminPr',
            'show adminPr',
            'editar adminPr',
            'eliminar adminPr',
            'ver adminCe',
            'show adminCe',
            'editar adminCe',
            'eliminar adminCe',
            'ver adminCh',
            'show adminCh',
            'editar adminCh',
            'eliminar adminCh',
            'ver adminEm',
            'show adminEm',
            'editar adminEm',
            'eliminar adminEm',
            'ver adminOf',
            'show adminOf',
            'editar adminOf',
            'eliminar adminOf',
            'ver adminGe',
            'show adminGe',
            'editar adminGe',
            'eliminar adminGe',
            'ver reporte',
            'ver reportes',
            'ver costos',
            'show costos',
            'ver cv',
            'show cv',
            'ver documentos',
            'show documentos'
        ]);

        // Asignar permisos al rol responsable estadal
        $rolResponsableEstadal->givePermissionTo([
            'ver produccion',
            'crear produccion',
            'editar produccion',
            'ver certificate',
            'crear certificate',
            'editar certificate',
            'ver chamba',
            'crear chamba',
            'editar chamba',
            'ver emprender',
            'crear emprender',
            'editar emprender',
            'ver oficio',
            'crear oficio',
            'editar oficio',
        ]);

        // Asignar rol admin al primer usuario (opcional)
        //$usuarioAdmin = User::find(1);
        //if ($usuarioAdmin) {
          //  $usuarioAdmin->assignRole('admin');
        //}
    }
}