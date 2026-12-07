@extends('layouts.general')

@section('content')

 <!-- ======================== HEADER / NAV con fondo semi-transparente y blanco ======================== -->
 <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md shadow-lg border-b border-rose-200">
        <div class="container mx-auto px-5 md:px-8 py-3 flex flex-wrap items-center justify-between">
            <div class="flex items-center gap-2">
                <i class="fas fa-briefcase text-2xl text-rose-600"></i>
                <span class="font-bold text-xl tracking-tight text-gray-800">Vamos a <span class="text-lime-600">Trabajar</span></span>
                <span class="hidden md:inline-block ml-2 text-xs font-medium bg-rose-100 text-rose-700 px-2 py-0.5 rounded-full">Producción · Trabajo · Emprendimiento</span>
            </div>
            <nav class="flex gap-5 text-sm font-medium text-gray-700">
                <a href="#programa1" class="hover:text-lime-600 transition">Prácticas Profesionales</a>
                <a href="#programa2" class="hover:text-lime-600 transition">Ocupaciones Emergentes</a>
                <a href="#programa3" class="hover:text-lime-600 transition">Crear y Crecer</a>
                <a href="#programa4" class="hover:text-lime-600 transition">Manos al Campo</a>
                <!--<a href="#programa5" class="hover:text-lime-600 transition">Certificate Joven Venezuela</a>-->
            </nav>
        </div>
    </header>

   <!-- ======================== HERO SECTION sobre fondo rose-600 con tarjeta blanca interna ======================== -->
<div class="container mx-auto px-5 md:px-8 pt-8 pb-4">
    <div class="hero-gradient-overlay rounded-3xl shadow-2xl overflow-hidden relative">
        <div class="px-6 md:px-12 py-16 md:py-24 text-white">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm rounded-full px-4 py-1.5 text-sm font-medium mb-6">
                    <i class="fas fa-hands-helping text-lime-300"></i>
                    <span>Vértice 2 - Vamos a Trabajar</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-tight tracking-tight">Producción, trabajo y <span class="text-lime-300">emprendimiento</span> para la juventud venezolana</h1>
                <p class="text-lg md:text-xl text-rose-100 mt-6 max-w-2xl">Construyendo oportunidades para el desarrollo del sector joven trabajador y emprendedor desde la potenciación de las potencialidades de la juventud venezolana en todo el territorio nacional</p>
                <div class="flex flex-wrap gap-4 mt-10">
                    <a href="#inscripcion" class="btn-lime text-gray-900 font-semibold px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-2"><i class="fas fa-arrow-right"></i> Registrate Ahora</a>
                </div>
            </div>
        </div>
        
        <!-- IMAGEN MÁS CENTRADA Y MÁS AMPLIA -->
        <div class="mb-8 ml-8">
            <img src="{{asset('img/logo5.png')}}" alt="Logo" 
            class="absolute top-[45%] -translate-y-1/2 right-2 lg:right-10 w-56 md:w-72 lg:w-96 xl:w-[26rem] h-auto object-contain rounded-2xl shadow-2xl opacity-90 ">
        </div>

        <div class="absolute bottom-0 right-0 opacity-20">
            <i class="fas fa-chalkboard-user text-9xl -mb-8"></i>
        </div>
    </div>
</div>
    <!-- ======================== PROGRAMA 1: MI PRIMERA CHAMBA (Imagen 1) ======================== -->
    <div id="programa1" class="container mx-auto px-5 md:px-8 py-6">
        <div class="section-container p-6 md:p-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-10 border-b border-rose-200 pb-5">
                <div>
                    <span class="text-rose-500 font-bold text-sm uppercase tracking-wider"><i class="fas fa-briefcase mr-1"></i> Programa estrella</span>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mt-1">Prácticas   <span class="text-rose-600">Joven</span></h2>
                    <p class="text-gray-500 max-w-2xl mt-2">“Juventud Productiva en Acción” – Oportunidades reales y pasantías formal.</p>
                </div>
                <div class="flex flex-wrap gap-4 mt-10">
                    <a href="{{ url('curriculums') }}" class="btn-lime text-gray-900 font-semibold px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-2"><i class="fas fa-arrow-right"></i>Crear CV</a>
                </div>
                <div class="bg-lime-trans rounded-full px-4 py-1 text-sm font-semibold text-lime-700 border border-lime-200"><i class="far fa-calendar-alt"></i> Constituyente de Trabajadores · Dic 2025</div>
            </div>
            <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-5">
                <div class="card-white rounded-2xl p-5 shadow-md border border-gray-100"><div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-xl font-black mb-4">1</div><h3 class="font-bold text-lg">Registro & Caracterización</h3><p class="text-gray-600 text-sm mt-2">Censo nacional de jóvenes (formales/técnicos/empíricos). Mapa de Capacidades Juveniles y Mapa de Soluciones.</p></div>
                <div class="card-white rounded-2xl p-5 shadow-md border border-gray-100"><div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-xl font-black mb-4">2</div><h3 class="font-bold text-lg">Alianza Productiva</h3><p class="text-gray-600 text-sm mt-2">Mesas con MINTRABAJO, MINCOMERCIO, universidades, zonas económicas y empresas públicas/privadas.</p></div>
                <div class="card-white rounded-2xl p-5 shadow-md border border-gray-100"><div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-xl font-black mb-4">3</div><h3 class="font-bold text-lg">ExpoFeria Nacional</h3><p class="text-gray-600 text-sm mt-2">Stands con vacantes activas, entrevistas directas, selección en sitio y vinculación inmediata.</p></div>
                <div class="card-white rounded-2xl p-5 shadow-md border border-gray-100"><div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-xl font-black mb-4">4</div><h3 class="font-bold text-lg">Evaluación & Seguimiento</h3><p class="text-gray-600 text-sm mt-2">Indicadores de permanencia, desempeño, satisfacción. Informe Nacional trimestral.</p></div>
                <div class="card-white rounded-2xl p-5 shadow-md border border-gray-100"><div class="w-12 h-12 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center text-xl font-black mb-4">5</div><h3 class="font-bold text-lg">Formación & Proyección</h3><p class="text-gray-600 text-sm mt-2">Ética, compromiso social, debates para la Constituyente de Trabajadores y reentrenamiento.</p></div>
            </div>
            <div class="mt-8 bg-rose-50 p-5 rounded-xl border-l-8 border-lime-500"><p class="text-sm text-gray-700 flex gap-3 items-start"><i class="fas fa-chalkboard text-lime-600 mt-0.5"></i> <span><strong>Mapa Productivo Nacional Juvenil</strong> — Articulación directa con iniciativas productivas jóvenes en todo el territorio para identificar oportunidades de crecimiento, incersión laboral y aumento de las capacidades productivas en el aporte del sector joven al PIB venezolano </span></p></div>
        </div>
    </div>

    <!-- ======================== PROGRAMA 2: OCUPACIONES EMERGENTES (Imagen 2) ======================== -->
    <div id="programa2" class="container mx-auto px-5 md:px-8 py-6">
        <div class="section-container p-6 md:p-8">
            <div class="mb-8 text-center md:text-left">
                <span class="inline-block bg-rose-200 text-rose-800 px-3 py-1 rounded-full text-xs font-semibold mb-2"><i class="fas fa-chart-line"></i> Trabajos del futuro</span>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800">Ocupaciones <span class="text-rose-600">Emergentes</span></h2>
                <p class="text-gray-500 max-w-2xl mt-2"> Políticas de inclusión para el empoderamiento productivo.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="card-soft rounded-xl p-6 shadow-md"><i class="fas fa-stethoscope text-3xl text-lime-600 mb-3"></i><h3 class="font-bold text-xl">1. Diagnóstico sectores emergentes</h3><p class="text-gray-600 text-sm">Identificación de factores de , pobreza y desigualdad social que afectan el empleo juvenil.</p></div>
                <div class="card-soft rounded-xl p-6 shadow-md"><i class="fas fa-users text-3xl text-lime-600 mb-3"></i><h3 class="font-bold text-xl">2. Organización por gremios pilotos</h3><p class="text-gray-600 text-sm">Grupos de trabajo para mejorar calidad de vida y programas piloto productivos.</p></div>
                <div class="card-soft rounded-xl p-6 shadow-md"><i class="fas fa-chalkboard-user text-3xl text-lime-600 mb-3"></i><h3 class="font-bold text-xl">3. Diseño apoyo integral</h3><p class="text-gray-600 text-sm">Capacitación en prevención de enfermedades, promoción de hábitos saludables y acompañamiento.</p></div>
                <div class="card-soft rounded-xl p-6 shadow-md"><i class="fas fa-calendar-check text-3xl text-lime-600 mb-3"></i><h3 class="font-bold text-xl">4. Eventos estratégicos</h3><p class="text-gray-600 text-sm">Fortalecimiento participación ciudadana y toma de decisiones en salud pública.</p></div>
                <div class="card-soft rounded-xl p-6 shadow-md"><i class="fas fa-landmark text-3xl text-lime-600 mb-3"></i><h3 class="font-bold text-xl">5. Incidencia políticas públicas</h3><p class="text-gray-600 text-sm">Identificación de causas de discriminación y oportunidades para abordar problemáticas estructurales.</p></div>
                <div class="card-soft rounded-xl p-6 shadow-md"><i class="fas fa-chart-simple text-3xl text-lime-600 mb-3"></i><h3 class="font-bold text-xl">6. Proyección consolidación</h3><p class="text-gray-600 text-sm">Proyectos productivos sostenibles para eficiencia y sostenibilidad de procesos.</p></div>
            </div>
            <div class="mt-8 text-center text-gray-500 text-sm italic bg-rose-50 py-3 rounded-xl">🔹 “ Vamos a Trabajar” – Producción, trabajo y emprendimiento 🔹</div>
        </div>
    </div>

    <!-- ======================== PROGRAMA 3: EMPRENDIMIENTO / VÉRTICE 1 (Imagen 3) ======================== -->
    <div id="programa3" class="container mx-auto px-5 md:px-8 py-6">
        <div class="section-container p-6 md:p-8">
            <div class="flex flex-wrap gap-6 justify-between items-end border-b border-rose-200 pb-4 mb-8">
                <div><div class="flex items-center gap-2"><i class="fas fa-lightbulb text-2xl text-lime-500"></i><span class="text-rose-600 font-bold uppercase text-sm">Vértice 2 · Vamos a Trabajar</span></div><h2 class="text-3xl md:text-4xl font-bold mt-1">Crear Y <span class="text-rose-600">Crecer</span></h2></div>
                <div class="flex flex-wrap gap-4 mt-10">
                    <a href="{{ route('estructura-costos.index') }}" class="btn-lime text-gray-900 font-semibold px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-2"><i class="fas fa-arrow-right"></i>Crear Estructura de Costo</a>
                </div>
                <div class="bg-rose-50 rounded-lg px-4 py-2 text-sm font-mono text-rose-700">Sistema Nacional de Ferias & Fondo Nacional</div>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gradient-to-br from-white to-rose-50 rounded-2xl p-6 shadow border border-rose-100 card-white"><div class="text-3xl font-black text-lime-600 mb-2">1</div><h3 class="font-bold text-xl">Formación</h3><p class="text-gray-600 text-sm mt-1">Centros de formación empresarial en todos los estados + plataforma digital gratuita con mentorías.</p><div class="mt-3 text-xs text-rose-600"></div></div>
                <div class="bg-gradient-to-br from-white to-rose-50 rounded-2xl p-6 shadow border border-rose-100 card-white"><div class="text-3xl font-black text-lime-600 mb-2">2</div><h3 class="font-bold text-xl">Formalización</h3><p class="text-gray-600 text-sm mt-1">Oficinas del emprendedor por municipio, ventanilla única y Plan de Atención a PYME nacional.</p></div>
                <div class="bg-gradient-to-br from-white to-rose-50 rounded-2xl p-6 shadow border border-rose-100 card-white"><div class="text-3xl font-black text-lime-600 mb-2">3</div><h3 class="font-bold text-xl">Financiamiento</h3><p class="text-gray-600 text-sm mt-1">Fondo Nacional de Emprendimiento: recursos público-privados, condiciones flexibles, impacto social.</p></div>
                <div class="bg-gradient-to-br from-white to-rose-50 rounded-2xl p-6 shadow border border-rose-100 card-white"><div class="text-3xl font-black text-lime-600 mb-2">4</div><h3 class="font-bold text-xl">Ferias & Comercialización</h3><p class="text-gray-600 text-sm mt-1">Red de ferias locales, regionales y nacionales, circuitos comerciales y consumo de productos venezolanos.</p></div>
            </div>
            <div class="mt-8 p-5 bg-lime-trans rounded-2xl flex flex-col md:flex-row justify-between items-center gap-3 border border-lime-200"><span><i class="fas fa-handshake mr-2 text-lime-600"></i> <strong>Red de Apoyo Interinstitucional</strong> — Instituciones,  monitoreo de impacto territorial.</span><span class="text-xs bg-white px-4 py-2 rounded-full shadow text-rose-600">Seguimiento integral al emprendedor</span></div>
        </div>
    </div>

    <!-- ======================== PROGRAMA 4: VOCACIÓN AGRÍCOLA Y PECUARIA (Imagen 4) ======================== -->
    <div id="programa4" class="container mx-auto px-5 md:px-8 py-6">
        <div class="section-container p-6 md:p-8">
        <div class="flex flex-wrap justify-between items-center mb-6">
                <div><span class="text-rose-700 font-bold text-sm tracking-wider"><i class="fas fa-tractor"></i> Programa Soberanía Productiva</span><h2 class="text-3xl md:text-4xl font-bold text-gray-800"> "Manos Al Campo"</h2><p class="text-gray-500">Plan de la Patria 2025 · UPF y EPS comunales</p></div>
                <div class="flex flex-wrap gap-4 mt-10">
                    <a href="{{ route('proyectos.index') }}" class="btn-lime text-gray-900 font-semibold px-6 py-3 rounded-xl shadow-lg transition flex items-center gap-2"><i class="fas fa-arrow-right"></i>Crear proyecto</a>
                </div>
                <div class="bg-white rounded-full shadow px-5 py-2 text-sm font-semibold text-lime-700 border border-lime-200">Articulación con Comunas</div>
            </div>
            <div class="grid md:grid-cols-5 gap-5">
                <div class="bg-white rounded-xl p-5 shadow border-l-4 border-lime-500"><div class="font-black text-lime-600 text-2xl">1</div><h4 class="font-bold">Organización & Diagnóstico</h4><p class="text-xs text-gray-500 mt-1">Convocatoria con comunas/UPF, diagnóstico de capacidades productivas (cultivos y crianza).</p></div>
                <div class="bg-white rounded-xl p-5 shadow border-l-4 border-lime-500"><div class="font-black text-lime-600 text-2xl">2</div><h4 class="font-bold">Formación INCES</h4><p class="text-xs text-gray-500 mt-1">Técnicas sostenibles, manejo de cultivos, sanidad animal y gestión de UPF especializadas.</p></div>
                <div class="bg-white rounded-xl p-5 shadow border-l-4 border-lime-500"><div class="font-black text-lime-600 text-2xl">3</div><h4 class="font-bold">Diseño Proyecto</h4><p class="text-xs text-gray-500 mt-1">Rubros estratégicos, encadenamiento productivo, postcosecha y procesamiento primario.</p></div>
                <div class="bg-white rounded-xl p-5 shadow border-l-4 border-lime-500"><div class="font-black text-lime-600 text-2xl">4</div><h4 class="font-bold">Formalización + Financiamiento</h4><p class="text-xs text-gray-500 mt-1">UPF/EPS, fondos BANCOEX y FONDAS, supervisión MPPAT y Gran Misión Venezuela Joven.</p></div>
                <div class="bg-white rounded-xl p-5 shadow border-l-4 border-lime-500"><div class="font-black text-lime-600 text-2xl">5</div><h4 class="font-bold">Ejecución & Comercialización</h4><p class="text-xs text-gray-500 mt-1">Redes de Abastecimiento Soberano, ferias comunales y monitoreo de calidad.</p></div>
            </div>
            <div class="mt-8 text-sm text-center text-rose-800 bg-rose-100/60 p-3 rounded-lg"><i class="fas fa-seedling mr-1 text-lime-600"></i> Prioridad a proyectos de Consulta Nacional Popular y metas de producción comunal</div>
        </div>
    </div>

    <!-- ======================== PROGRAMA 5: CERTIFICACIÓN DE SABERES PRODUCTIVOS (Imagen 5) ======================== -->
<!--<div id="programa5" class="container mx-auto px-5 md:px-8 py-6">
        <div class="section-container p-6 md:p-8">
            <div class="text-center mb-10"><span class="bg-lime-100 text-lime-800 px-3 py-1 rounded-full text-xs font-semibold">Vértice 2 — Certificación</span><h2 class="text-3xl md:text-4xl font-bold mt-2">Certificate Joven <span class="text-rose-600">Venezuela</span></h2><p class="text-gray-500">Reconocemos tu experiencia, acreditamos tu talento para empleo formal o continuidad educativa</p></div>
            <div class="flex flex-col md:flex-row gap-8 items-stretch">
                <div class="flex-1 bg-rose-50/40 rounded-2xl p-7 shadow-sm border border-rose-100">
                    <div class="flex flex-col gap-5">
                        <div class="flex gap-4 items-start"><div class="bg-rose-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">1</div><div><h3 class="font-bold">Inscripción y Diagnóstico</h3><p class="text-sm text-gray-600">Registro y declaración del perfil productivo. INCES identifica saber a validar alineado con perfiles ocupacionales.</p></div></div>
                        <div class="flex gap-4 items-start"><div class="bg-rose-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">2</div><div><h3 class="font-bold">Construcción de Portafolio</h3><p class="text-sm text-gray-600">Documentación de trayectoria, logros y competencias.</p></div></div>
                        <div class="flex gap-4 items-start"><div class="bg-rose-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">3</div><div><h3 class="font-bold">Evaluación Integral</h3><p class="text-sm text-gray-600">Teórico-práctica: valida "saber-hacer", experiencia empírica y "saber técnico" asociado al oficio.</p></div></div>
                        <div class="flex gap-4 items-start"><div class="bg-rose-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">4</div><div><h3 class="font-bold">Certificación Oficial</h3><p class="text-sm text-gray-600">Certificado de Saberes Productivos INCES, equivalente a título técnico, válido en Sistema Nacional de Cualificaciones.</p></div></div>
                        <div class="flex gap-4 items-start"><div class="bg-rose-600 text-white rounded-full w-8 h-8 flex items-center justify-center font-bold">5</div><div><h3 class="font-bold">Inserción Productiva o Educativa</h3><p class="text-sm text-gray-600">Acceso a empleo formal, bachillerato productivo, educación superior o creación de emprendimientos.</p></div></div>
                    </div>
                </div>
                <div class="flex-1 bg-lime-50 rounded-2xl p-7 flex flex-col justify-center text-center border-2 border-dashed border-lime-400" >
                <img src="{{ asset('img/certificatehd.png') }}" alt="" class="bg-cover">
    <p class="font-semibold">Certificado con validez nacional</p>
    <p class="text-sm text-gray-500 mt-2">Equivalente a título técnico en el perfil certificado. Impulsa tu carrera laboral y educativa.</p>
    
    <div class="mt-5 flex justify-center gap-3 text-xs font-medium flex-wrap">
        <span class="bg-white px-3 py-1 rounded-full shadow border border-rose-200"><i class="fas fa-briefcase text-rose-500"></i> Empleo formal</span>
        <span class="bg-white px-3 py-1 rounded-full shadow border border-rose-200"><i class="fas fa-graduation-cap text-rose-500"></i> Continuidad estudios</span>
        <span class="bg-white px-3 py-1 rounded-full shadow border border-rose-200"><i class="fas fa-store text-rose-500"></i> Emprendimiento</span>
    </div>
</div>
            </div>
        </div>
    </div>
-->
    <!-- ======================== LLAMADO A LA ACCIÓN / INSCRIPCIÓN con fondo rose-800 y botones lime-500 ======================== -->
    <div id="inscripcion" class="container mx-auto px-5 md:px-8 py-6">
        <div class="inscripcion-section rounded-3xl shadow-2xl py-16 px-6 md:py-20 text-center text-white">
            <i class="fas fa-hands-clapping text-5xl text-lime-300 mb-4"></i>
            <h2 class="text-3xl md:text-5xl font-bold">Trabaja por la Venezuela productiva</h2>
            <p class="text-rose-100 text-lg mt-3 max-w-2xl mx-auto">Regístrate en el Sistema Nacional “Vértice 2 - Vamos a Trabajar” y accede a Pasantías, financiamientos y formación gratuita.</p>
            <div class="flex flex-wrap justify-center gap-5 mt-8">
                <a href="{{ url('registro') }}"><button class="btn-lime text-gray-900 font-bold px-8 py-3 rounded-xl shadow-lg transition text-lg"><i class="fas fa-edit mr-2"></i> REGÍSTRATE AQUÍ</button></a>
            </div>
            <p class="text-sm text-rose-200 mt-6">Plataforma nacional articulada con Gran Misión Venezuela Joven, INCES, MINJUVENTUD, MINTRABAJO.</p>
        </div>
    </div>

    <!-- ======================== FOOTER con contraste oscuro ======================== -->
    <footer class="bg-slate-900 text-gray-400 py-12 px-5 mt-8 border-t border-rose-700">
        <div class="container mx-auto max-w-6xl flex flex-col md:flex-row justify-between gap-8">
            <div><div class="flex items-center gap-2 text-white"><i class="fas fa-briefcase text-lime-500"></i><span class="font-bold text-xl">Vértice 2 - Vamos a Trabajar</span></div><p class="text-sm mt-2 max-w-xs">Producción, trabajo y emprendimiento para la juventud venezolana. Programa integral de empleo y desarrollo productivo.</p></div>
            <div class="flex gap-12">
                <div><h4 class="text-white text-sm font-semibold">Programas</h4><ul class="text-xs space-y-1 mt-2"><li>Prácticas Profesionales</li><li>Ocupaciones Emergentes</li><li>Fondo Emprendimiento</li><li>Vocación Agrícola</li><li>Certificación INCES</li></ul></div>
                <div><h4 class="text-white text-sm font-semibold">Articulación</h4><ul class="text-xs space-y-1 mt-2"><li>Gran Misión Venezuela Joven</li><li>Constituyente Trabajadores 2025</li><li>MPPAT · BANCOEX · FONDAS</li><li>EmprenderJuntos</li></ul></div>
            </div>
        </div>
        <div class="text-center text-xs text-gray-500 border-t border-slate-800 mt-10 pt-6">© 2026 Vamos a Trabajar · Soberanía laboral y desarrollo juvenil. Hecho para la transformación productiva.</div>
    </footer>


@endsection