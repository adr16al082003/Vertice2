<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProduccionController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminPrController;
use App\Http\Controllers\TareaController;
use App\Http\Controllers\InforController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ChambaController;
use App\Http\Controllers\EmprenderController;
use App\Http\Controllers\OficioController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\AdminCeController;
use App\Http\Controllers\AdminChController;
use App\Http\Controllers\AdminEmController;
use App\Http\Controllers\AdminOfController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RegistrosInjController;
use App\Http\Controllers\GerenciaController;
use App\Http\Controllers\ReporteInjController;
use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\EstructuraCostoController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\CostoController;








Route::get('/informacion', [InforController::class, 'index'])->name('infor.index');



// Ruta de Registro
Route::get('/registro', [RegistroController::class, 'index'])->name('registro.index');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');
Route::get('/registrado/{id}', [RegistroController::class, 'success'])->name('registro.success');

Route::prefix('registrosInj')->group(function () {
    Route::get('/', [RegistrosInjController::class, 'index'])->name('registrosInj.index');
    Route::get('/success/{id}', [RegistrosInjController::class, 'success'])->name('registrosInj.success'); // Corregido
    Route::get('/create', [RegistrosInjController::class, 'create'])->name('registrosInj.create'); // Agregado
    Route::post('/', [RegistrosInjController::class, 'store'])->name('registrosInj.store');
});

Route::get('/curriculums', [CurriculumController::class, 'index'])->name('curriculum.index');
Route::post('/curriculum', [CurriculumController::class, 'store'])->name('curriculum.store');
Route::get('/curriculum/{curriculum}', [CurriculumController::class, 'show'])->name('curriculum.show');


//rutas de estructura de costo
Route::prefix('estructura-costos')->name('estructura-costos.')->group(function () {
    Route::get('/', [EstructuraCostoController::class, 'index'])->name('index');
    Route::post('/', [EstructuraCostoController::class, 'store'])->name('store');
    Route::get('/{estructuraCosto}', [EstructuraCostoController::class, 'show'])->name('show');
    
});


Route::prefix('generador-proyectos')->name('proyectos.')->group(function () {
    Route::get('/', [ProyectoController::class, 'index'])->name('index');
    Route::post('/', [ProyectoController::class, 'store'])->name('store');
    Route::get('/{proyecto}', [ProyectoController::class, 'show'])->name('show');
});



// Ruta de Dashboard (Protegida por Auth de Breeze)
Route::get('/', function () {
    return view('bienvenidos.index');
})->middleware(['auth', 'verified'])->name('bienvenidos.index');

// Grupo de rutas que requieren haber iniciado sesión
// CORRECCIÓN: Usar un array para múltiples middlewares
Route::middleware(['auth', 'check.session.expiry'])->group(function () {

    // Admin - Solo usuarios con permisos de admin
    Route::middleware('can:ver admin')->group(function () {
        Route::resource('/admin', AdminController::class);
        
        Route::prefix('api')->group(function () {
            Route::get('/usuarios', [AdminController::class, 'getUsuarios'])->name('api.usuarios.index');
            Route::post('/usuarios', [AdminController::class, 'store'])->name('api.usuarios.store');
            Route::get('/usuarios/{id}', [AdminController::class, 'show'])->name('api.usuarios.show');
            Route::put('/usuarios/{id}', [AdminController::class, 'update'])->name('api.usuarios.update');
            Route::delete('/usuarios/{id}', [AdminController::class, 'destroy'])->name('api.usuarios.destroy');
        });
    });

    // admin Conuco Joven
    Route::prefix('adminPr')->middleware('can:ver adminPr')->group(function () {
        Route::get('/', [AdminPrController::class, 'index'])->name('adminPr.index');
        Route::get('/registro/{id}/show', [AdminPrController::class, 'show'])->name('adminPr.show');
        Route::get('/registro/{id}/edit', [AdminPrController::class, 'edit'])->name('adminPr.edit');
        Route::put('/registro/{id}', [AdminPrController::class, 'update'])->name('adminPr.update');
        Route::delete('/registro/{id}', [AdminPrController::class, 'destroy'])->name('adminPr.destroy');
    });

    // admin Certificate
    Route::prefix('adminCe')->middleware('can:ver adminCe')->group(function () {
        Route::get('/', [AdminCeController::class, 'index'])->name('adminCe.index');
        Route::get('/registro/{id}/show', [AdminCeController::class, 'show'])->name('adminCe.show');
        Route::get('/registro/{id}/edit', [AdminCeController::class, 'edit'])->name('adminCe.edit');
        Route::put('/registro/{id}', [AdminCeController::class, 'update'])->name('adminCe.update');
        Route::delete('/registro/{id}', [AdminCeController::class, 'destroy'])->name('adminCe.destroy');
    });

   

      // admin mi primera Chamba
    Route::prefix('adminCh')->middleware('can:ver adminCh')->group(function () {
        Route::get('/', [AdminChController::class, 'index'])->name('adminCh.index');
        Route::get('/registro/{id}/show', [AdminChController::class, 'show'])->name('adminCh.show');
        Route::get('/registro/{id}/edit', [AdminChController::class, 'edit'])->name('adminCh.edit');
        Route::put('/registro/{id}', [AdminChController::class, 'update'])->name('adminCh.update');
        Route::delete('/registro/{id}', [AdminChController::class, 'destroy'])->name('adminCh.destroy');
    });

    // admin Emprender 
    Route::prefix('adminEm')->middleware('can:ver adminEm')->group(function () {
        Route::get('/', [AdminEmController::class, 'index'])->name('adminEm.index');
        Route::get('/registro/{id}/show', [AdminEmController::class, 'show'])->name('adminEm.show');
        Route::get('/registro/{id}/edit', [AdminEmController::class, 'edit'])->name('adminEm.edit');
        Route::put('/registro/{id}', [AdminEmController::class, 'update'])->name('adminEm.update');
        Route::delete('/registro/{id}', [AdminEmController::class, 'destroy'])->name('adminEm.destroy');
    });

    // admin oficio 
    Route::prefix('adminOf')->middleware('can:ver adminOf')->group(function () {
        Route::get('/', [AdminOfController::class, 'index'])->name('adminOf.index');
        Route::get('/registro/{id}/show', [AdminOfController::class, 'show'])->name('adminOf.show');
        Route::get('/registro/{id}/edit', [AdminOfController::class, 'edit'])->name('adminOf.edit');
        Route::put('/registro/{id}', [AdminOfController::class, 'update'])->name('adminOf.update');
        Route::delete('/registro/{id}', [AdminOfController::class, 'destroy'])->name('adminOf.destroy');
    });

      // admin gerencia
      Route::prefix('adminGe')->middleware('can:ver adminGe')->group(function () {
        Route::get('/', [GerenciaController::class, 'index'])->name('adminGe.index');
        Route::get('/registro/{id}/show', [GerenciaController::class, 'show'])->name('adminGe.show');
        Route::get('/registro/{id}/edit', [GerenciaController::class, 'edit'])->name('adminGe.edit');
        Route::put('/registro/{id}', [GerenciaController::class, 'update'])->name('adminGe.update');
        Route::delete('/registro/{id}', [GerenciaController::class, 'destroy'])->name('adminGe.destroy');
    });

    // admin reportes 
    Route::prefix('reportes')->middleware('can:ver reporte')->group(function () {
        Route::get('/', [ReporteController::class, 'index'])->name('reportes.index');
    });

     // admin reportes 
     Route::prefix('reporteInj')->middleware('can:ver reportes')->group(function () {
        Route::get('/', [ReporteInjController::class, 'index'])->name('reporteInj.index');
    });


    Route::get('/', [WelcomeController::class, 'index'])->name('bienvenido.index');

// Producción - Accesible para admin y responsable_estadal
Route::prefix('produccion')->middleware('can:ver produccion')->group(function () {
    Route::get('/', [ProduccionController::class, 'index'])->name('produccion.index');
    Route::post('/save', [ProduccionController::class, 'save'])->name('produccion.save');
    Route::get('/data', [ProduccionController::class, 'getData'])->name('produccion.data');
    Route::get('/state/{state_id}', [ProduccionController::class, 'getByState'])->name('produccion.state');
    Route::delete('/delete/{state_id}', [ProduccionController::class, 'delete'])->name('produccion.delete');
});

   // Tarea - Solo accesible para admin
   Route::prefix('mapa')->middleware('can:ver tarea')->group(function () {
    Route::get('/', [TareaController::class, 'index'])->name('mapa.index');
    Route::post('/guardar-estado', [TareaController::class, 'guardarEstado'])->name('tarea.guardarEstado');
    Route::get('/obtener-estado/{state_id}', [TareaController::class, 'obtenerEstado'])->name('tarea.obtenerEstado');
    Route::get('/todos-estados', [TareaController::class, 'obtenerTodosEstados'])->name('tarea.obtenerTodosEstados');
});

    // Certificate - Accesible para admin y responsable_estadal
Route::prefix('certificate')->middleware('can:ver certificate')->group(function () {
    Route::get('/', [CertificateController::class, 'index'])->name('certificate.index');
    Route::post('/save', [CertificateController::class, 'save'])->name('certificate.save');
    Route::get('/data', [CertificateController::class, 'getData'])->name('certificate.data');
    Route::get('/state/{state_id}', [CertificateController::class, 'getByState'])->name('certificate.state');
    Route::delete('/delete/{state_id}', [CertificateController::class, 'delete'])->name('certificate.delete');
});

    // Chamba - Accesible para admin y responsable_estadal
    Route::prefix('chamba')->middleware('can:ver chamba')->group(function () {
        Route::get('/', [ChambaController::class, 'index'])->name('chamba.index');
        Route::post('/save', [ChambaController::class, 'save'])->name('chamba.save');
        Route::get('/data', [ChambaController::class, 'getData'])->name('chamba.data');
        Route::get('/state/{state_id}', [ChambaController::class, 'getByState'])->name('chamba.state');
        Route::delete('/delete/{state_id}', [ChambaController::class, 'delete'])->name('chamba.delete');
    });

    // Emprender - Accesible para admin y responsable_estadal
    Route::prefix('emprender')->middleware('can:ver emprender')->group(function () {
        Route::get('/', [EmprenderController::class, 'index'])->name('emprender.index');
        Route::post('/save', [EmprenderController::class, 'save'])->name('emprender.save');
        Route::get('/data', [EmprenderController::class, 'getData'])->name('emprender.data');
        Route::get('/state/{state_id}', [EmprenderController::class, 'getByState'])->name('emprender.state');
        Route::delete('/delete/{state_id}', [EmprenderController::class, 'delete'])->name('emprender.delete');
    });

     // Oficio - Accesible para admin y responsable_estadal
    Route::prefix('oficio')->middleware('can:ver oficio')->group(function () {
        Route::get('/', [OficioController::class, 'index'])->name('oficio.index');
        Route::post('/save', [OficioController::class, 'save'])->name('oficio.save');
        Route::get('/data', [OficioController::class, 'getData'])->name('oficio.data');
        Route::get('/state/{state_id}', [OficioController::class, 'getByState'])->name('oficio.state');
        Route::delete('/delete/{state_id}', [OficioController::class, 'delete'])->name('oficio.delete');
    });

// admin documento 
Route::prefix('documentos')->middleware('can:ver documentos')->group(function () {
    Route::get('/', [DocumentoController::class, 'index'])->name('documentos.index');
    Route::delete('/{documento}', [DocumentoController::class, 'destroy'])->name('documentos.destroy');
    Route::get('/{documento}', [DocumentoController::class, 'show'])->name('documentos.show');
});
// admin cv
Route::prefix('cv')->middleware('can:ver cv')->group(function () {
    Route::get('/', [CvController::class, 'index'])->name('cv.index');
    Route::delete('/{documento}', [CvController::class, 'destroy'])->name('cv.destroy');
    Route::get('/{documento}', [CvController::class, 'show'])->name('cv.show');
});

// admin estructura de costo
Route::prefix('costos')->middleware('can:ver costos')->group(function () {
    Route::get('/', [CostoController::class, 'index'])->name('costos.index');
    Route::delete('/{documento}', [CostoController::class, 'destroy'])->name('costos.destroy');
    Route::get('/{documento}', [CostoController::class, 'show'])->name('costos.show');
});



    // Rutas del Perfil de Usuario (Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';