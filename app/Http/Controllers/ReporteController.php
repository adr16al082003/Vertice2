<?php

namespace App\Http\Controllers;

use App\Models\Registro;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Throwable;

class ReporteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (Gate::denies('ver reportes')) {
            return redirect()->route('bienvenidos.index')
                ->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        try {
            $conteoProgramas = Registro::select('programa', DB::raw('count(*) as total'))
                ->groupBy('programa')
                ->get();

            $conteoProgramas = $conteoProgramas->map(function ($item) {
                $nombresLegibles = [
                    'conuco_joven'      => 'Manos Al Campo',
                    'emprender_juntos'  => 'Crear y Crecer',
                    'empleos_oficios'   => 'Ocupaciones Oficios',
                    'mi_primera_chamba' => 'Prácticas Profesionales',
                    'certificate_joven' => 'Certificate Joven',
                ];

                $clave = strtolower(trim((string) $item->programa));
                $item->programa = $nombresLegibles[$clave] ?? ucwords(str_replace('_', ' ', $clave));

                return $item;
            });

            $totalParticipantes = (int) $conteoProgramas->sum('total');

            $estadosConuco = $this->getEstadosPorPrograma('CONUCO JOVEN');
            $estadosEmprender = $this->getEstadosPorPrograma('EMPRENDER JUNTOS');
            $estadosCertificate = $this->getEstadosPorPrograma('CERTIFICATE JOVEN');
            $estadosChamba = $this->getEstadosPorPrograma('MI PRIMERA CHAMBA');
            $estadosOficios = $this->getEstadosPorPrograma('OFICIOS EMERGENTES');

            $totalConuco = array_sum($estadosConuco);
            $totalEmprender = array_sum($estadosEmprender);
            $totalCertificate = array_sum($estadosCertificate);
            $totalChamba = array_sum($estadosChamba);
            $totalOficios = array_sum($estadosOficios);

            return view('reportes.index', compact(
                'conteoProgramas',
                'totalParticipantes',
                'estadosConuco',
                'estadosEmprender',
                'estadosCertificate',
                'estadosChamba',
                'estadosOficios',
                'totalConuco',
                'totalEmprender',
                'totalCertificate',
                'totalChamba',
                'totalOficios'
            ));
        } catch (Throwable $e) {
            Log::error('Error en ReporteController@index', [
                'user_id' => Auth::id(),
                'error'   => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return view('reportes.index', [
                'conteoProgramas'    => collect([]),
                'totalParticipantes' => 0,
                'estadosConuco'      => ['activo' => 0, 'pendiente' => 0, 'inactivo' => 0],
                'estadosEmprender'   => ['activo' => 0, 'pendiente' => 0, 'inactivo' => 0],
                'estadosCertificate' => ['activo' => 0, 'pendiente' => 0, 'inactivo' => 0],
                'estadosChamba'      => ['activo' => 0, 'pendiente' => 0, 'inactivo' => 0],
                'estadosOficios'     => ['activo' => 0, 'pendiente' => 0, 'inactivo' => 0],
                'totalConuco'        => 0,
                'totalEmprender'     => 0,
                'totalCertificate'   => 0,
                'totalChamba'        => 0,
                'totalOficios'       => 0,
                'error'              => 'No se pudieron cargar las estadísticas en este momento.',
            ]);
        }
    }

    private function getEstadosPorPrograma(string $programa): array
    {
        $estadisticas = Registro::select('estatus', DB::raw('count(*) as total'))
            ->where('programa', $programa)
            ->groupBy('estatus')
            ->pluck('total', 'estatus')
            ->toArray();

        return [
            'activo'    => (int) ($estadisticas['activo'] ?? 0),
            'pendiente' => (int) ($estadisticas['pendiente'] ?? 0),
            'inactivo'  => (int) ($estadisticas['inactivo'] ?? 0),
        ];
    }
}