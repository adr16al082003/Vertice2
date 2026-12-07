@extends('layouts.curriculum')

@section('content')
<div class="max-w-4xl mx-auto my-8 p-8 md:p-12 rounded-[2rem]
            bg-slate-900/60 backdrop-blur-2xl
            border border-cyan-400/20
            shadow-[0_8px_40px_rgba(6,182,212,0.25)]
            ring-1 ring-white/5">

    {{-- Encabezado --}}
    <div class="relative mb-8">
        <div class="absolute inset-x-0 -top-4 mx-auto w-24 h-1 rounded-full bg-gradient-to-r from-transparent via-cyan-400 to-transparent"></div>
        <h1 class="text-4xl md:text-5xl text-center font-extrabold mb-2
                   bg-gradient-to-r from-cyan-300 via-sky-200 to-blue-400
                   bg-clip-text text-transparent tracking-tight">
            Generador de CV vertice "2"
        </h1>
        <p class="text-center text-cyan-100/80 mb-2 font-medium tracking-wide">
            Completa tus datos y crea tu curriculum profesional
        </p>
        <div class="mx-auto w-32 h-px bg-gradient-to-r from-transparent via-cyan-400/60 to-transparent"></div>
    </div>

    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-rose-500/20 backdrop-blur-xl
                    border border-rose-400/40 text-rose-100 shadow-[0_4px_24px_rgba(244,63,94,0.35)]">
            <ul class="list-disc list-inside text-sm space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('curriculum.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
        @csrf

        {{-- ===== DATOS PERSONALES ===== --}}
        <section class="rounded-3xl p-6 bg-slate-800/40 backdrop-blur-xl
                        border border-cyan-400/15 shadow-[0_4px_28px_rgba(6,182,212,0.15)]
                        hover:border-cyan-400/30 transition-colors duration-300">
            <h2 class="text-xl font-semibold text-cyan-100 border-b border-cyan-400/25 pb-2 mb-5 flex items-center gap-3 tracking-wide">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]"></span>
                Datos Personales
                <span class="ml-auto text-xs font-mono text-cyan-400/60">01</span>
            </h2>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Foto tipo carnet</label>
                    <input type="file" name="foto" accept="image/*" class="neu-input mt-1">
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Nombre y apellido completo</label>
                    <input type="text" name="nombre_completo" value="{{ old('nombre_completo') }}" class="neu-input mt-1" required>
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Edad</label>
                    <input type="number" name="edad" value="{{ old('edad') }}" class="neu-input mt-1" required>
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">C.I.</label>
                    <input type="text" name="cedula" value="{{ old('cedula') }}" placeholder="V-XX.XXX.XXX" class="neu-input mt-1" required>
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Ubicación</label>
                    <input type="text" name="ubicacion" value="{{ old('ubicacion') }}" placeholder="Ciudad, Estado, Direccion Corta" class="neu-input mt-1" required>
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Teléfono / WhatsApp</label>
                    <input type="text" name="telefono" value="{{ old('telefono') }}" placeholder="04XX-XXX XX XX" class="neu-input mt-1" required>
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Correo electrónico</label>
                    <input type="email" name="correo" value="{{ old('correo') }}" class="neu-input mt-1" required>
                </div>
                <div>
                    <label class="text-sm text-cyan-100/90 font-semibold tracking-wide">Redes sociales (Instagram / Facebook)</label>
                    <input type="text" name="redes" value="{{ old('redes') }}" placeholder="@usuario / linkedin.com/in/..." class="neu-input mt-1">
                </div>
            </div>
        </section>

        {{-- ===== PERFIL ===== --}}
        <section class="rounded-3xl p-6 bg-slate-800/40 backdrop-blur-xl
                        border border-cyan-400/15 shadow-[0_4px_28px_rgba(6,182,212,0.15)]
                        hover:border-cyan-400/30 transition-colors duration-300">
            <h2 class="text-xl font-semibold text-cyan-100 border-b border-cyan-400/25 pb-2 mb-5 flex items-center gap-3 tracking-wide">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]"></span>
                Perfil Profesional
                <span class="ml-auto text-xs font-mono text-cyan-400/60">02</span>
            </h2>
            <textarea name="perfil_profesional" rows="3" class="neu-input" required>{{ old('perfil_profesional') }}</textarea>
        </section>

        {{-- ===== EXPERIENCIA ===== --}}
        <section class="rounded-3xl p-6 bg-slate-800/40 backdrop-blur-xl
                        border border-cyan-400/15 shadow-[0_4px_28px_rgba(6,182,212,0.15)]
                        hover:border-cyan-400/30 transition-colors duration-300">
            <h2 class="text-xl font-semibold text-cyan-100 border-b border-cyan-400/25 pb-2 mb-5 flex items-center gap-3 tracking-wide">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]"></span>
                Experiencia Laboral
                <span class="ml-auto text-xs font-mono text-cyan-400/60">03</span>
            </h2>
            <div id="experiencias" class="space-y-4"></div>
            <button type="button" onclick="agregarExperiencia()" class="neu-btn-sm mt-4 bg-gradient-to-r from-cyan-500 via-sky-500 to-blue-600
                           border border-cyan-300/40
                           shadow-[0_8px_32px_rgba(6,182,212,0.55)]
                           hover:shadow-[0_12px_40px_rgba(6,182,212,0.8)]
                           hover:-translate-y-0.5 transition-all duration-300">+ Agregar experiencia</button>
        </section>

        {{-- ===== EDUCACIÓN ===== --}}
        <section class="rounded-3xl p-6 bg-slate-800/40 backdrop-blur-xl
                        border border-cyan-400/15 shadow-[0_4px_28px_rgba(6,182,212,0.15)]
                        hover:border-cyan-400/30 transition-colors duration-300">
            <h2 class="text-xl font-semibold text-cyan-100 border-b border-cyan-400/25 pb-2 mb-5 flex items-center gap-3 tracking-wide">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]"></span>
                Educación
                <span class="ml-auto text-xs font-mono text-cyan-400/60">04</span>
            </h2>
            <div id="educaciones" class="space-y-4"></div>
            <button type="button" onclick="agregarEducacion()" class="neu-btn-sm mt-4 bg-gradient-to-r from-cyan-500 via-sky-500 to-blue-600
                           border border-cyan-300/40
                           shadow-[0_8px_32px_rgba(6,182,212,0.55)]
                           hover:shadow-[0_12px_40px_rgba(6,182,212,0.8)]
                           hover:-translate-y-0.5 transition-all duration-300">+ Agregar educación</button>
        </section>

        {{-- ===== CURSOS ===== --}}
        <section class="rounded-3xl p-6 bg-slate-800/40 backdrop-blur-xl
                        border border-cyan-400/15 shadow-[0_4px_28px_rgba(6,182,212,0.15)]
                        hover:border-cyan-400/30 transition-colors duration-300">
            <h2 class="text-xl font-semibold text-cyan-100 border-b border-cyan-400/25 pb-2 mb-5 flex items-center gap-3 tracking-wide">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]"></span>
                Cursos y Capacitaciones
                <span class="ml-auto text-xs font-mono text-cyan-400/60">05</span>
            </h2>
            <div id="cursos" class="space-y-4"></div>
            <button type="button" onclick="agregarCurso()" class="neu-btn-sm mt-4 bg-gradient-to-r from-cyan-500 via-sky-500 to-blue-600
                           border border-cyan-300/40
                           shadow-[0_8px_32px_rgba(6,182,212,0.55)]
                           hover:shadow-[0_12px_40px_rgba(6,182,212,0.8)]
                           hover:-translate-y-0.5 transition-all duration-300">+ Agregar curso</button>
        </section>

        {{-- ===== HABILIDADES ===== --}}
        <section class="rounded-3xl p-6 bg-slate-800/40 backdrop-blur-xl
                        border border-cyan-400/15 shadow-[0_4px_28px_rgba(6,182,212,0.15)]
                        hover:border-cyan-400/30 transition-colors duration-300">
            <h2 class="text-xl font-semibold text-cyan-100 border-b border-cyan-400/25 pb-2 mb-5 flex items-center gap-3 tracking-wide">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_12px_rgba(34,211,238,0.9)]"></span>
                Conocimientos / Habilidades
                <span class="ml-auto text-xs font-mono text-cyan-400/60">06</span>
            </h2>
            <div id="habilidades" class="space-y-3"></div>
            <button type="button" onclick="agregarHabilidad()" class="neu-btn-sm mt-4 bg-gradient-to-r from-cyan-500 via-sky-500 to-blue-600
                           border border-cyan-300/40
                           shadow-[0_8px_32px_rgba(6,182,212,0.55)]
                           hover:shadow-[0_12px_40px_rgba(6,182,212,0.8)]
                           hover:-translate-y-0.5 transition-all duration-300">+ Agregar habilidad</button>
        </section>

        {{-- BOTÓN FINAL --}}
        <div class="text-center pt-4">
            <button type="submit"
                    class="px-12 py-4 rounded-2xl text-lg font-semibold tracking-wide text-white
                           bg-gradient-to-r from-cyan-500 via-sky-500 to-blue-600
                           border border-cyan-300/40
                           shadow-[0_8px_32px_rgba(6,182,212,0.55)]
                           hover:shadow-[0_12px_40px_rgba(6,182,212,0.8)]
                           hover:-translate-y-0.5 transition-all duration-300">
                Generar Curriculum 
            </button>
            <p class="mt-3 text-xs font-mono text-cyan-300/50 tracking-widest"> · PDF · 2026</p>
        </div>
    </form>
</div>

<script>
    // --- EXPERIENCIA ---
    function agregarExperiencia() {
        const div = document.createElement('div');
        div.className = 'rounded-2xl p-4 grid md:grid-cols-2 gap-3 bg-slate-800/50 backdrop-blur-xl border border-cyan-400/15 shadow-[0_4px_20px_rgba(6,182,212,0.15)]';
        div.innerHTML = `
            <input type="text" name="experiencia_cargo[]" placeholder="Cargo" class="neu-input">
            <input type="text" name="experiencia_empresa[]" placeholder="Empresa" class="neu-input">
            <input type="text" name="experiencia_fecha[]" placeholder="Mes Año – Mes Año / Presente" class="neu-input md:col-span-2">
            <textarea name="experiencia_tareas[]" placeholder="Una tarea por línea" rows="3" class="neu-input md:col-span-2"></textarea>
            <label class="md:col-span-2 flex items-center gap-2 text-sm text-cyan-100/90 font-semibold tracking-wide cursor-pointer select-none">
                <input type="hidden" name="experiencia_actual[]" value="0">
                <input type="checkbox" name="experiencia_actual[]" value="1"
                       class="w-4 h-4 accent-cyan-400 rounded">
                Actualmente trabajo aquí
            </label>
        `;
        document.getElementById('experiencias').appendChild(div);
    }

    // --- EDUCACIÓN ---
    function agregarEducacion() {
        const div = document.createElement('div');
        div.className = 'rounded-2xl p-4 grid md:grid-cols-3 gap-3 bg-slate-800/50 backdrop-blur-xl border border-cyan-400/15 shadow-[0_4px_20px_rgba(6,182,212,0.15)]';
        div.innerHTML = `
            <input type="text" name="educacion_titulo[]" placeholder="Título / Estado" class="neu-input">
            <input type="text" name="educacion_instituto[]" placeholder="Instituto / Universidad" class="neu-input">
            <input type="text" name="educacion_anio[]" placeholder="Año" class="neu-input">
            <select name="educacion_estado[]" class="neu-input md:col-span-3">
                <option value="">-- Estado (opcional) --</option>
                <option value="Egresado">Egresado</option>
                <option value="Actualmente cursando">Actualmente cursando</option>
                <option value="Congelado">No Culminado</option>
                
            </select>
        `;
        document.getElementById('educaciones').appendChild(div);
    }

    // --- CURSOS ---
    function agregarCurso() {
        const div = document.createElement('div');
        div.className = 'rounded-2xl p-4 grid md:grid-cols-3 gap-3 bg-slate-800/50 backdrop-blur-xl border border-cyan-400/15 shadow-[0_4px_20px_rgba(6,182,212,0.15)]';
        div.innerHTML = `
            <input type="text" name="cursos_nombre[]" placeholder="Curso / Taller" class="neu-input">
            <input type="text" name="cursos_institucion[]" placeholder="Institución" class="neu-input">
            <input type="text" name="cursos_anio[]" placeholder="Año" class="neu-input">
        `;
        document.getElementById('cursos').appendChild(div);
    }

    // --- HABILIDADES ---
    function agregarHabilidad() {
        const div = document.createElement('div');
        div.innerHTML = `<input type="text" name="habilidades[]" placeholder="Ej: Manejo de Excel" class="neu-input">`;
        document.getElementById('habilidades').appendChild(div);
    }

    // Arrancar con uno de cada uno
    agregarExperiencia();
    agregarEducacion();
    agregarCurso();
    agregarHabilidad();
</script>

{{-- Componentes Tailwind (agrega esto UNA vez en resources/css/app.css, no en la vista) --}}
{{--
@layer components {
  .neu-input {
    @apply w-full px-4 py-3 rounded-xl
           bg-slate-900/60 backdrop-blur-xl
           border border-cyan-400/20
           text-cyan-50 placeholder-cyan-200/40
           shadow-[inset_0_1px_0_rgba(255,255,255,0.08)]
           focus:outline-none focus:ring-2 focus:ring-cyan-400/60
           focus:border-cyan-300/60 focus:bg-slate-900/80
           transition-all duration-300;
  }
  .neu-btn-sm {
    @apply px-5 py-2 rounded-xl text-sm font-semibold
           text-cyan-100 bg-slate-800/60 backdrop-blur-xl
           border border-cyan-400/25
           shadow-[0_4px_16px_rgba(6,182,212,0.25)]
           hover:bg-slate-700/70 hover:border-cyan-300/50
           hover:text-white hover:-translate-y-0.5
           transition-all duration-300;
  }
}
--}}
@endsection