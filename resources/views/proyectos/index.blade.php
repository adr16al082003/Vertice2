@extends('layouts.proyecto')

@section('content')
<div class="max-w-5xl mx-auto py-10 px-4">
        <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
            <div class="bg-indigo-600 px-8 py-6">
                <h1 class="text-2xl md:text-3xl font-bold text-white">Generador de Proyectos</h1>
                <p class="text-indigo-100 mt-1">Completa los 10 apartados para generar tu documento.</p>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 px-6 py-3 m-6 rounded-lg">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('proyectos.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-10">
                @csrf

                {{-- 1. PORTADA --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">1. Portada</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Título del proyecto</label>
                            <input type="text" name="titulo_proyecto" value="{{ old('titulo_proyecto') }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nombre del autor o equipo</label>
                            <input type="text" name="autor_equipo" value="{{ old('autor_equipo') }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Institución u organización (opcional)</label>
                            <input type="text" name="institucion" value="{{ old('institucion') }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Fecha de presentación</label>
                            <input type="date" name="fecha_presentacion" value="{{ old('fecha_presentacion') }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>
                    </div>
                </section>

                {{-- 2. RESUMEN EJECUTIVO --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">2. Resumen Ejecutivo</h2>
                    <textarea name="resumen_ejecutivo" rows="5" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" placeholder="Síntesis clara y concisa del documento (máximo una página)..." required>{{ old('resumen_ejecutivo') }}</textarea>
                </section>

                {{-- 3. PROBLEMA Y JUSTIFICACIÓN --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">3. Planteamiento del Problema y Justificación</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Problema (necesidad insatisfecha o dolor del mercado)</label>
                            <textarea name="problema" rows="4" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('problema') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Justificación (importancia y beneficios)</label>
                            <textarea name="justificacion" rows="4" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('justificacion') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 4. OBJETIVOS --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">4. Objetivos del Proyecto</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Objetivo General</label>
                            <textarea name="objetivo_general" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('objetivo_general') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Objetivos Específicos</label>
                            <textarea name="objetivos_especificos" rows="4" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('objetivos_especificos') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 5. ESTUDIO DE MERCADO --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">5. Estudio de Mercado</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Análisis de la Demanda y Oferta</label>
                            <textarea name="analisis_demanda_oferta" rows="4" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('analisis_demanda_oferta') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Propuesta de Valor</label>
                            <textarea name="propuesta_valor" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('propuesta_valor') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Estrategia de Comercialización</label>
                            <textarea name="estrategia_comercializacion" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('estrategia_comercializacion') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 6. ESTUDIO TÉCNICO Y OPERATIVO --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">6. Estudio Técnico y Operativo</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Localización y Tamaño</label>
                            <textarea name="localizacion_tamano" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('localizacion_tamano') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Proceso Productivo</label>
                            <textarea name="proceso_productivo" rows="4" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('proceso_productivo') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Requerimientos Operativos</label>
                            <textarea name="requerimientos_operativos" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('requerimientos_operativos') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 7. ESTUDIO ORGANIZACIONAL Y LEGAL --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">7. Estudio Organizacional y Legal</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Estructura Administrativa</label>
                            <textarea name="estructura_administrativa" rows="4" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('estructura_administrativa') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Marco Legal</label>
                            <textarea name="marco_legal" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('marco_legal') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 8. ESTUDIO FINANCIERO --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">8. Estudio Financiero</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Inversión Inicial</label>
                            <textarea name="inversion_inicial" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('inversion_inicial') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Costos de Operación</label>
                            <textarea name="costos_operacion" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('costos_operacion') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Proyección de Ingresos</label>
                            <textarea name="proyeccion_ingresos" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('proyeccion_ingresos') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Evaluación Financiera</label>
                            <textarea name="evaluacion_financiera" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('evaluacion_financiera') }}</textarea>
                        </div>
                    </div>
                </section>

                {{-- 9. CONCLUSIONES --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">9. Conclusiones y Recomendaciones</h2>
                    <textarea name="conclusiones_recomendaciones" rows="5" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('conclusiones_recomendaciones') }}</textarea>
                </section>

                {{-- 10. ANEXOS (FOTOS) --}}
                <section>
                    <h2 class="text-lg font-semibold text-indigo-700 border-b pb-2 mb-4">10. Anexos (Fotos)</h2>
                    <p class="text-sm text-gray-500 mb-3">Puedes adjuntar varias imágenes (JPG, PNG, WEBP, GIF). Máximo 5 MB cada una.</p>

                    <div class="flex items-center justify-center w-full">
                        <label for="anexos" class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-indigo-300 rounded-lg cursor-pointer bg-indigo-50 hover:bg-indigo-100 transition">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <svg class="w-8 h-8 mb-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.9A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                </svg>
                                <p class="mb-2 text-sm text-gray-600"><span class="font-semibold">Haz clic para subir</span> o arrastra las fotos</p>
                                <p class="text-xs text-gray-500">JPG, PNG, WEBP o GIF (máx. 5 MB)</p>
                            </div>
                            <input id="anexos" name="anexos[]" type="file" accept="image/*" multiple class="hidden">
                        </label>
                    </div>

                    <div id="preview-anexos" class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-4"></div>
                </section>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="reset" class="px-6 py-2.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                        Limpiar
                    </button>
                    <button type="submit" class="px-8 py-2.5 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow">
                        Generar Proyecto
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('anexos').addEventListener('change', function (e) {
            const preview = document.getElementById('preview-anexos');
            preview.innerHTML = '';
            Array.from(e.target.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = ev => {
                    const div = document.createElement('div');
                    div.className = 'relative group';
                    div.innerHTML = `
                        <img src="${ev.target.result}" class="w-full h-24 object-cover rounded-lg shadow">
                        <span class="absolute bottom-1 left-1 bg-black/60 text-white text-[10px] px-1.5 py-0.5 rounded truncate max-w-[90%]">${file.name}</span>
                    `;
                    preview.appendChild(div);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    @endsection