<?php

namespace Database\Factories;

use App\Models\Registro;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Faker\Generator as Faker;

class RegistroFactory extends Factory
{
    protected $model = Registro::class;

    // Listado de nombres venezolanos (masculinos y femeninos mezclados)
    protected static $nombresVenezolanos = [
        'Juan', 'María', 'José', 'Ana', 'Luis', 'Carmen', 'Carlos', 'Rosa', 
        'Jesús', 'Mercedes', 'Antonio', 'Francisca', 'Pedro', 'Gladys', 
        'Rafael', 'Yolanda', 'Miguel', 'Patricia', 'Alejandro', 'Elizabeth',
        'Jorge', 'Lorena', 'Ramón', 'Cristina', 'Víctor', 'Nelly', 
        'Ángel', 'Coromoto', 'Manuel', 'Marianela', 'Eduardo', 'Douglas',
        'Ricardo', 'Andreína', 'Fernando', 'Gabriela', 'Francisco', 'Liliana'
    ];

    // Listado de apellidos venezolanos comunes
    protected static $apellidosVenezolanos = [
        'González', 'Rodríguez', 'Pérez', 'García', 'Martínez', 'Sánchez', 
        'López', 'Díaz', 'Hernández', 'Flores', 'Mendoza', 'Jiménez', 
        'Morales', 'Rivas', 'Vargas', 'Castillo', 'Gómez', 'Fernández', 
        'Álvarez', 'Romero', 'Suárez', 'Ortega', 'Rangel', 'Márquez', 
        'Briceño', 'Aguilar', 'Caldera', 'Paredes', 'Velásquez', 'Salazar'
    ];

    // Estados de Venezuela (con algunos municipios y parroquias de ejemplo)
    protected static $estados = [
        'Distrito Capital', 'Miranda', 'Carabobo', 'Zulia', 'Lara', 
        'Bolívar', 'Aragua', 'Anzoátegui', 'Táchira', 'Mérida'
    ];

    protected static $municipiosPorEstado = [
        'Distrito Capital' => ['Libertador'],
        'Miranda' => ['Sucre', 'Baruta', 'Chacao', 'El Hatillo', 'Guaicaipuro'],
        'Carabobo' => ['Valencia', 'Naguanagua', 'Puerto Cabello', 'Guacara'],
        'Zulia' => ['Maracaibo', 'San Francisco', 'Cabimas', 'La Cañada'],
        'Lara' => ['Iribarren', 'Palavecino', 'Jiménez', 'Crespo'],
        'Bolívar' => ['Caroni', 'Heres', 'Angostura', 'Sifontes'],
        'Aragua' => ['Girardot', 'Mariño', 'Zamora', 'Urdaneta'],
        'Anzoátegui' => ['Simón Bolívar', 'Sotillo', 'Guanipa', 'Peñalver'],
        'Táchira' => ['San Cristóbal', 'Cárdenas', 'Capacho', 'Lobatera'],
        'Mérida' => ['Libertador', 'Sucre', 'Campo Elías', 'Tovar'],
    ];

    protected static $parroquiasPorMunicipio = [
        'Libertador' => ['23 de Enero', 'Altagracia', 'Catedral', 'La Candelaria', 'El Recreo'],
        'Sucre' => ['Petare', 'Leoncio Martínez', 'Caucagüita', 'La Dolorita'],
        'Baruta' => ['El Cafetal', 'Las Minas', 'Nuestra Señora del Rosario'],
        'Chacao' => ['Bello Campo', 'Altamira', 'El Rosal'],
        'Valencia' => ['Catedral', 'El Socorro', 'San José', 'Santa Rosa'],
        'Maracaibo' => ['Bolívar', 'Cecilio Acosta', 'Coquivacoa', 'Juana de Ávila'],
        'Iribarren' => ['El Cují', 'Tamaca', 'Unión', 'Santa Rosa'],
        'Caroni' => ['Cachamay', 'Chirica', 'Once de Abril', 'Universidad'],
        'Girardot' => ['Las Delicias', 'José Casanova Godoy', 'Madre María de San José'],
    ];

    protected static $comunasEjemplo = [
        'Comuna Socialista Simón Bolívar', 'Consejo Comunal El Maizal', 
        'Comuna 13 de Abril', 'Consejo Comunal Los Pinos', 
        'Comuna Productiva Tierra Libre', 'Consejo Comunal Brisas del Lago',
        'Comuna Cacique Tiuna', 'Consejo Comunal 5 de Julio'
    ];

    public function definition()
    {
        // Seleccionar un programa de forma ponderada (más registros para 'mi_primera_chamba')
        $programas = [
            'conuco_joven'      => 25,
            'emprender_juntos'  => 25,
            'empleos_oficios'   => 25,
            'mi_primera_chamba' => 35,   // ← Mayor cantidad
            'certificate_joven' => 20,
        ];
        $programa = $this->getWeightedProgram($programas);

        // Datos base comunes a todos los programas con nombres venezolanos
        $nombre = $this->faker->randomElement(self::$nombresVenezolanos);
        $apellido = $this->faker->randomElement(self::$apellidosVenezolanos);
        $nombreCompleto = $nombre . ' ' . $apellido;
        $cedula = $this->faker->numberBetween(20000000, 34000000);
        $telefono = $this->generateVenezuelanPhone();
        $correo = strtolower($nombre . '.' . $apellido) . '@' . $this->faker->freeEmailDomain();
        
        // Generar fecha de nacimiento (entre 15 y 35 años atrás)
        $fecha = $this->faker->dateTimeBetween('-35 years', '-15 years')->format('Y-m-d');
        
        // Calcular edad basada en la fecha de nacimiento
        $nacimiento = new \DateTime($fecha);
        $hoy = new \DateTime();
        $edad = $hoy->diff($nacimiento)->y;
        
        

        // Seleccionar ubicación geográfica realista
        $estado = $this->faker->randomElement(self::$estados);
        $municipio = $this->faker->randomElement(self::$municipiosPorEstado[$estado] ?? ['Libertador']);
        $parroquias = self::$parroquiasPorMunicipio[$municipio] ?? ['Parroquia Principal'];
        $parroquia = $this->faker->randomElement($parroquias);
        $comuna = $this->faker->randomElement(self::$comunasEjemplo);

        // Generar datos_especificos según el programa
        $datosEspecificos = $this->generateSpecificData($programa);

        return [
            'nombre'            => $nombreCompleto,
            'cedula'            => (string) $cedula,
            'telefono'          => $telefono,
            'correo'            => $correo,
            'nacionalidad'      => $this->faker->randomElement(['V', 'E']), // V: Venezolano, E: Extranjero
            'genero'            => $this->faker->randomElement(['M', 'F']), // M: Masculino, F: Femenino
            'edad'              => $edad,
            'estado'            => $estado,
            'municipio'         => $municipio,
            'parroquia'         => $parroquia,
            'comuna'            => $comuna,
            'fecha'             => $fecha,
            'programa'          => $programa,
            'sintesis_curricular' => null, // No se generan archivos reales en factory
            'datos_especificos' => $datosEspecificos,
            'estatus'           => 'inactivo',
        ];
    }

    /**
     * Selecciona un programa respetando la ponderación.
     */
    private function getWeightedProgram(array $programas): string
    {
        $total = array_sum($programas);
        $rand = mt_rand(1, $total);
        $cumulative = 0;
        foreach ($programas as $programa => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $programa;
            }
        }
        return array_key_first($programas);
    }

    /**
     * Genera un número telefónico venezolano válido.
     */
    private function generateVenezuelanPhone(): string
    {
        $operators = ['0412', '0414', '0416', '0424', '0422', '0426'];
        $prefix = $this->faker->randomElement($operators);
        $number = $this->faker->numerify('#######'); // 7 dígitos
        return $prefix . $number;
    }

    /**
     * Genera el JSON datos_especificos según el programa.
     */
    private function generateSpecificData(string $programa): array
    {
        switch ($programa) {
            case 'conuco_joven':
                return [
                    'nombre_unidad'         => $this->faker->company . ' Agrícola',
                    'tenencia_tierra'       => $this->faker->randomElement(['propia', 'arrendada', 'comodato', 'adjudicacion', 'ocupacion', 'otros']),
                    'hectareas'             => $this->faker->randomFloat(1, 0.5, 50),
                    'vocacion'              => $this->faker->randomElement(['vegetal', 'animal', 'mixta']),
                    'cantidad_personas'     => $this->faker->numberBetween(1, 20),
                    'rubros'                => $this->faker->randomElement(['Maíz, Caraotas', 'Yuca, Plátano', 'Café, Cacao', 'Hortalizas', 'Frutas']),
                    'cantidad_produccion'   => $this->faker->randomFloat(1, 0.1, 100) . ' ton',
                    'tiene_proyecto'        => $this->faker->boolean(70) ? 'si' : 'no',
                    'pilar_acompanamiento'  => $this->faker->randomElement(['entrega tierras', 'formativo tecnico', 'dotacion financiamiento', 'distribucion logistica', 'otros']),
                    'requerimiento'         => $this->faker->sentence(10),
                ];

            case 'emprender_juntos':
                $documentos = $this->faker->randomElements(['acta_constitutiva', 'registro_mercantil', 'rif', 'permisos_sanitarios', 'inces', 'otros'], $this->faker->numberBetween(0, 3));
                if ($this->faker->boolean(20)) $documentos[] = 'ninguno';
                return [
                    'nombre_emprendimiento'    => $this->faker->company,
                    'actividad_economica'      => $this->faker->catchPhrase,
                    'comercializacion'         => $this->faker->randomElement(['redes_sociales', 'local_fisico', 'otros']),
                    'documentos'               => array_unique($documentos),
                    'registrado_plataforma'    => $this->faker->boolean(60) ? 'si' : 'no',
                    'pilar_emprender'          => $this->faker->randomElement(['formacion', 'formalizacion', 'financiamiento', 'feria']),
                    'requerimiento_emprender'  => $this->faker->sentence(8),
                ];

            case 'empleos_oficios':
                $ocupacion = $this->faker->randomElement(['barberia', 'delivery', 'community_manager', 'ecommerce', 'tecnologico', 'freelance', 'mecanico', 'otros_oficios']);
                $data = [
                    'ocupacion'            => $ocupacion,
                    'experiencia'          => $this->faker->numberBetween(0, 15),
                    'certificacion'        => $this->faker->boolean(40) ? 'si' : 'no',
                    'pilar_oficios'        => $this->faker->randomElement(['agremiacion', 'certificacion_oficio', 'financiamiento_oficio', 'otros_oficios_pilar']),
                    'requerimiento_oficios'=> $this->faker->sentence(8),
                ];
                if ($ocupacion === 'otros_oficios') {
                    $data['otro_oficio'] = $this->faker->jobTitle;
                }
                return $data;

            case 'mi_primera_chamba':
                $areaInteres = $this->faker->randomElement(['administrativo', 'tecnologia', 'comunicacion', 'pasantia', 'otros_interes']);
                $data = [
                    'experiencia_laboral'      => $this->faker->boolean(30) ? 'si' : 'no',
                    'nivel_instruccion'        => $this->faker->randomElement(['bachiller', 'tecnico', 'licenciado']),
                    'area_interes'             => $areaInteres,
                    'Hablilidades_competencia' => $this->faker->paragraph(2),
                ];
                if ($areaInteres === 'otros_interes') {
                    $data['otro_interes'] = $this->faker->word;
                }
                return $data;

            case 'certificate_joven':
                return [
                    'entidad_trabajo'           => $this->faker->company,
                    'cargo'                     => $this->faker->jobTitle,
                    'anos_trabajando'           => $this->faker->numberBetween(1, 20),
                    'certificacion_experiencia' => $this->faker->sentence(3),
                    'requerimiento_certificate' => $this->faker->sentence(8),
                ];

            default:
                return [];
        }
    }
}