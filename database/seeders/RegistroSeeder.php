<?php

namespace Database\Seeders;

use App\Models\Registro;
use Illuminate\Database\Seeder;

class RegistroSeeder extends Seeder
{
    public function run()
    {
        // Generar 130 registros usando el factory
        Registro::factory()->count(130)->create();
    }
}