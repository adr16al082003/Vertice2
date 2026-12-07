<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registro;
use App\Models\RegistrosInj;
use App\Models\Curriculum;
use App\Models\Proyecto;
use App\Models\EstructuraCosto;

class WelcomeController extends Controller
{
    public function index()
    {
        // Estadísticas de registros por programa (GMVJ)
        $totalRegistros = Registro::count();
        $conucoJoven = Registro::where('programa', 'CONUCO JOVEN')->count();
        $emprenderJuntos = Registro::where('programa', 'EMPRENDER JUNTOS')->count();
        $oficiosEmergentes = Registro::where('programa', 'OFICIOS EMERGENTES')->count();
        $miPrimeraChamba = Registro::where('programa', 'MI PRIMERA CHAMBA')->count();
        
        // Estadísticas INJ
        $totalInj = RegistrosInj::count();
        $proyectosAgricola = RegistrosInj::where('tipo', 'Agricola')->count();
        $proyectosSocial = RegistrosInj::where('tipo', 'Social')->count();
        $proyectosTecnologico = RegistrosInj::where('tipo', 'Tecnologico')->count();
        $proyectosInnovacion = RegistrosInj::where('tipo', 'Innovacion')->count();
        
        // ===== NUEVOS CONTADORES =====
        $totalCurriculums = Curriculum::count();
        $totalProyectos = Proyecto::count();
        $totalEstructurasCosto = EstructuraCosto::count();
        
        // Totales generales
        $totalGeneral = $totalRegistros + $totalInj;
        $pendientes = RegistrosInj::where('estatus', 'pendiente')->count();
        $aprobados = RegistrosInj::where('estatus', 'aprobado')->count();
        
        return view('bienvenidos.index', compact(
            'totalRegistros',
            'conucoJoven',
            'emprenderJuntos',
            'oficiosEmergentes',
            'miPrimeraChamba',
            'totalInj',
            'proyectosAgricola',
            'proyectosSocial',
            'proyectosTecnologico',
            'proyectosInnovacion',
            'totalGeneral',
            'pendientes',
            'aprobados',
            'totalCurriculums',
            'totalProyectos',
            'totalEstructurasCosto'
        ));
    }
}