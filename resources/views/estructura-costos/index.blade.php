@extends('layouts.costos')

@section('content')
<div class="max-w-6xl mx-auto py-10 px-4">

    <header class="mb-10 text-center">
        <h1 class="text-4xl font-bold bg-gradient-to-r from-emerald-400 to-cyan-400 bg-clip-text text-transparent">
            📊 Estructura de Costos Profesional
        </h1>
        <p class="text-slate-400 mt-2">Productores, vendedores y prestadores de servicios</p>
    </header>

    @if ($errors->any())
        <div class="mb-6 bg-red-500/20 border border-red-500 rounded-lg p-4">
            <ul class="list-disc list-inside text-red-200 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('estructura-costos.store') }}" method="POST" id="formCostos" class="space-y-8">
        @csrf

        {{-- INFO GENERAL --}}
        <section class="bg-slate-800/60 backdrop-blur rounded-2xl p-6 border border-slate-700">
            <h2 class="text-xl font-semibold mb-4 text-cyan-300">📋 Información General</h2>

            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm mb-1">Nombre del Producto/Servicio *</label>
                    <input type="text" name="nombre_producto" required value="{{ old('nombre_producto') }}"
                           class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-cyan-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Escribe el nombre exacto de lo que vendes. Ej: "Torta de chocolate", "Camisa deportiva", "Servicio de diseño gráfico".
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Nombre del Emprendimiento</label>
                    <input type="text" name="nombre_emprendimiento" value="{{ old('nombre_emprendimiento') }}"
                           class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-cyan-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Nombre de tu negocio o marca. Si aún no tienes uno, déjalo vacío o escribe tu nombre.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Tipo de Emprendimiento *</label>
                    <select name="tipo_emprendimiento" id="tipo_emprendimiento" required
                            class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-cyan-400 focus:outline-none">
                        <option value="productor" @selected(old('tipo_emprendimiento')=='productor')>🏭 Productor (yo fabrico)</option>
                        <option value="vendedor" @selected(old('tipo_emprendimiento')=='vendedor')>📦 Vendedor (yo revendo)</option>
                        <option value="servicios" @selected(old('tipo_emprendimiento')=='servicios')>💼 Servicios</option>
                    </select>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        <strong class="text-slate-400">Productor:</strong> tú fabricas el producto. <strong class="text-slate-400">Vendedor:</strong> compras y revendes. <strong class="text-slate-400">Servicios:</strong> ofreces tu tiempo o conocimiento.
                    </p>
                </div>
                <div class="md:col-span-3">
                    <label class="block text-sm mb-1">Descripción breve</label>
                    <textarea name="descripcion_producto" rows="2"
                              class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-cyan-400 focus:outline-none">{{ old('descripcion_producto') }}</textarea>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Describe en 1 o 2 líneas qué es tu producto o servicio, a quién va dirigido y qué lo hace diferente. Ej: "Tortas artesanales sin azúcar para personas diabéticas".
                    </p>
                </div>
            </div>

            <h3 class="text-md font-semibold mt-6 mb-3 text-cyan-200">🛒 ¿Cuánto vas a vender?</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1">Cantidad a vender *</label>
                    <input type="number" name="cantidad_vender" id="cantidad_vender" min="1" required
                           value="{{ old('cantidad_vender', 100) }}"
                           class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-cyan-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Número de unidades que planeas vender en el período seleccionado abajo. Sé realista: es mejor estimar bajo y superarlo, que estimar alto y frustrarte.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">En qué período *</label>
                    <select name="periodo_venta" id="periodo_venta" required
                            class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-cyan-400 focus:outline-none">
                        <option value="dia" @selected(old('periodo_venta')=='dia')>Por Día</option>
                        <option value="semana" @selected(old('periodo_venta')=='semana')>Por Semana</option>
                        <option value="mes" @selected(old('periodo_venta','mes')=='mes')>Por Mes</option>
                    </select>
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Frecuencia con la que planeas vender esa cantidad. Ej: si vendes 20 tortas por semana, elige "Por Semana" con cantidad 20.
                    </p>
                </div>
            </div>
            <p class="text-xs text-slate-400 mt-2">
                📌 Equivalente mensual estimado: <span id="equivalente-mes" class="text-cyan-300 font-semibold">100</span> unidades
            </p>
        </section>

        {{-- 1. COSTOS VARIABLES --}}
        <section class="bg-slate-800/60 backdrop-blur rounded-2xl p-6 border border-slate-700">
            <h2 class="text-xl font-semibold mb-1 text-emerald-300">1️⃣ Costos Variables</h2>
            <p class="text-xs text-slate-400 mb-4">
                Gastos totales del período seleccionado. Ejemplo: si vendes por semana, indica el gasto de la semana.
            </p>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm mb-1">Costo total en Materia Prima / Insumos</label>
                    <input type="number" step="0.01" min="0" name="gasto_materia_prima" data-cvu
                           value="{{ old('gasto_materia_prima', 0) }}"
                           class="cvu-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-emerald-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Lo que gastas en los ingredientes o materiales que se transforman en tu producto final. Ej: harina, huevos, tela, madera, etc. Es el costo total del período, no por unidad.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Costo total en Empaques y Presentación</label>
                    <input type="number" step="0.01" min="0" name="gasto_empaque_presentacion" data-cvu
                           value="{{ old('gasto_empaque_presentacion', 0) }}"
                           class="cvu-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-emerald-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Bolsas, cajas, etiquetas, cintas, stickers y cualquier material que uses para empacar o presentar el producto. Incluye también el diseño de etiquetas si aplica.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Costo total en Delivery / Transporte</label>
                    <input type="number" step="0.01" min="0" name="gasto_delivery_transporte" data-cvu
                           value="{{ old('gasto_delivery_transporte', 0) }}"
                           class="cvu-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-emerald-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Lo que pagas por entregar el producto al cliente. Incluye gasolina, moto-mensajería, envío por apps (Rappi, Uber, etc.) o costo de transporte público.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Costo del Producto por Unidad (compra)</label>
                    <input type="number" step="0.01" min="0" name="costo_producto_unidad" data-cvu
                           value="{{ old('costo_producto_unidad', 0) }}"
                           class="cvu-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-emerald-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Solo si eres <strong class="text-slate-400">vendedor/revendedor</strong>: cuánto te cuesta a ti comprar 1 unidad del producto que revenderás. Si eres productor, déjalo en 0.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Otros Costos Variables</label>
                    <input type="number" step="0.01" min="0" name="otros_costos_variables" data-cvu
                           value="{{ old('otros_costos_variables', 0) }}"
                           class="cvu-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-emerald-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Cualquier gasto imprevisto adicional que pueda surgir en la materia prima, mercancía o insumos: desperdicios, pruebas de producto, muestras gratis, mermas por error, etc.
                    </p>
                </div>
            </div>
        </section>

        {{-- 2. COSTOS FIJOS --}}
        <section class="bg-slate-800/60 backdrop-blur rounded-2xl p-6 border border-slate-700">
            <h2 class="text-xl font-semibold mb-1 text-amber-300">2️⃣ Gastos Fijos Mensuales</h2>
            <p class="text-xs text-slate-400 mb-4">Gastos recurrentes exista o no venta (siempre mensuales)</p>
            <div class="grid md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm mb-1">Gasto del Personal Trabajador</label>
                    <input type="number" step="0.01" min="0" name="gasto_personal" data-cfm
                           value="{{ old('gasto_personal', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-amber-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Sueldos, salarios o pagos a ayudantes, empleados o colaboradores. Si tú mismo trabajas solo, coloca 0 o un monto simbólico por tu tiempo.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Gasto en Alquiler de Espacio</label>
                    <input type="number" step="0.01" min="0" name="gasto_alquiler_espacio" data-cfm
                           value="{{ old('gasto_alquiler_espacio', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-amber-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Renta mensual del local, oficina, puesto de mercado, cocina industrial o espacio de trabajo. Si trabajas desde casa sin costo, déjalo en 0.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Gastos en Servicios Básicos</label>
                    <input type="number" step="0.01" min="0" name="gasto_servicios_basicos" data-cfm
                           value="{{ old('gasto_servicios_basicos', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-amber-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Agua, luz, gas, internet, teléfono. Calcula solo la parte proporcional que usas para el negocio (ej: si tu casa y negocio comparten, estima un %).
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Gastos en Herramientas Digitales / SaaS</label>
                    <input type="number" step="0.01" min="0" name="gasto_herramientas_digitales" data-cfm
                           value="{{ old('gasto_herramientas_digitales', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-amber-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Suscripciones mensuales: Canva Pro, Adobe, Shopify, dominio web, hosting, WhatsApp Business, software de facturación, etc.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Gastos de Equipamiento y Mantenimiento</label>
                    <input type="number" step="0.01" min="0" name="gasto_equipamiento_mantenimiento" data-cfm
                           value="{{ old('gasto_equipamiento_mantenimiento', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-amber-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Reparación de máquinas, hornos, computadoras, cambio de piezas, mantenimiento preventivo. No incluyas la compra inicial de equipos (eso es inversión).
                    </p>
                </div>
            </div>
        </section>

        {{-- 3. GASTOS OPERATIVOS --}}
        <section class="bg-slate-800/60 backdrop-blur rounded-2xl p-6 border border-slate-700">
            <h2 class="text-xl font-semibold mb-1 text-fuchsia-300">3️⃣ Gastos Operativos y Comercialización</h2>
            <p class="text-xs text-slate-400 mb-4">Marketing, marca y legales</p>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1">Publicidad y Marketing</label>
                    <input type="number" step="0.01" min="0" name="publicidad_marketing" data-cfm
                           value="{{ old('publicidad_marketing', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-fuchsia-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Anuncios en Facebook/Instagram, Google Ads, diseño de flyers, fotografía de producto, influencer, impresiones publicitarias, etc.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Gastos Administrativos y Legales</label>
                    <input type="number" step="0.01" min="0" name="gastos_administrativos_legales" data-cfm
                           value="{{ old('gastos_administrativos_legales', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-fuchsia-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Contador, permisos municipales, registro de marca, papelería, notaría, seguros, tasas legales, etc.
                    </p>
                </div>
            </div>
        </section>

        {{-- 4. FONDO DE RESERVA --}}
        <section class="bg-slate-800/60 backdrop-blur rounded-2xl p-6 border border-slate-700">
            <h2 class="text-xl font-semibold mb-1 text-rose-300">4️⃣ Fondo de Reserva / Imprevistos</h2>
            <p class="text-xs text-slate-400 mb-4">Cobertura de mermas y contingencias</p>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm mb-1">% Mermas o Desperdicios (3% - 5% recomendado)</label>
                    <input type="number" step="0.01" min="0" max="100" name="porcentaje_mermas" id="porcentaje_mermas"
                           value="{{ old('porcentaje_mermas', 3) }}"
                           class="w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-rose-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Porcentaje de producto que se daña, vence o se pierde antes de venderse. Ej: frutas que se pudren, tortas que se rompen. Recomendado: 3% a 5%.
                    </p>
                </div>
                <div>
                    <label class="block text-sm mb-1">Fondo de Imprevistos (monto mensual)</label>
                    <input type="number" step="0.01" min="0" name="fondo_imprevistos" data-cfm
                           value="{{ old('fondo_imprevistos', 0) }}"
                           class="cfm-input w-full bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-rose-400 focus:outline-none">
                    <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                        Dinero mensual que apartas para emergencias: se rompe la máquina, sube la materia prima, cliente no paga. Recomendado: 5-10% de los costos fijos totales.
                    </p>
                </div>
            </div>
        </section>

        {{-- MARGEN --}}
        <section class="bg-slate-800/60 backdrop-blur rounded-2xl p-6 border border-slate-700">
            <h2 class="text-xl font-semibold mb-4 text-indigo-300">💰 Margen de Ganancia Deseado</h2>
            <div>
                <label class="block text-sm mb-1">% Margen (ej: 30 para 30%)</label>
                <input type="number" step="0.01" min="0" max="99" name="margen_ganancia_deseado" id="margen"
                       value="{{ old('margen_ganancia_deseado', 30) }}"
                       class="w-full md:w-1/3 bg-slate-900/70 border border-slate-600 rounded-lg px-3 py-2 focus:border-indigo-400 focus:outline-none">
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed max-w-2xl">
                    ¿Cuánta ganancia quieres obtener por cada venta? El margen se aplica sobre el <strong class="text-slate-400">precio de venta final</strong>. Ej: 30% significa que si tu producto cuesta $10 producir, lo vendes en $14.28. Recomendado según rubro: <strong class="text-slate-400">20-30%</strong> (alimentos), <strong class="text-slate-400">40-50%</strong> (ropa/accesorios), <strong class="text-slate-400">50-70%</strong> (servicios digitales).
                </p>
            </div>
        </section>

        {{-- RESULTADO EN VIVO --}}
        <section class="bg-gradient-to-r from-emerald-900/60 to-cyan-900/60 rounded-2xl p-6 border border-emerald-500/40">
            <h2 class="text-xl font-semibold mb-4">🧮 Cálculo en Vivo</h2>
            <div class="grid md:grid-cols-3 lg:grid-cols-5 gap-4 text-center">
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Costo Variable Unit.</p>
                    <p class="text-2xl font-bold text-emerald-300" id="r-cvu">$0.00</p>
                </div>
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Costo Fijo Mensual</p>
                    <p class="text-2xl font-bold text-amber-300" id="r-cfm">$0.00</p>
                </div>
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Costo Fijo Unit.</p>
                    <p class="text-2xl font-bold text-fuchsia-300" id="r-cfu">$0.00</p>
                </div>
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Costo Total Unit.</p>
                    <p class="text-2xl font-bold text-rose-300" id="r-ctu">$0.00</p>
                </div>
                <div class="bg-slate-900/70 rounded-xl p-4 ring-2 ring-indigo-400">
                    <p class="text-xs text-slate-400">Precio de Venta</p>
                    <p class="text-3xl font-extrabold text-indigo-300" id="r-pv">$0.00</p>
                </div>
            </div>

            <div class="grid md:grid-cols-3 gap-4 text-center mt-4">
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Ganancia Unitaria</p>
                    <p class="text-xl font-bold text-emerald-400" id="r-gu">$0.00</p>
                </div>
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Ganancia Mensual Est.</p>
                    <p class="text-xl font-bold text-cyan-400" id="r-gm">$0.00</p>
                </div>
                <div class="bg-slate-900/70 rounded-xl p-4">
                    <p class="text-xs text-slate-400">Punto de Equilibrio (uds)</p>
                    <p class="text-xl font-bold text-amber-400" id="r-pe">0</p>
                </div>
            </div>

            <p class="text-xs text-slate-400 mt-4 text-center leading-relaxed">
                💡 <strong class="text-slate-300">Costo Variable Unitario:</strong> lo que cuesta producir 1 unidad (materia prima + empaque + delivery + mermas).<br>
                <strong class="text-slate-300">Costo Fijo Unitario:</strong> la parte de tus gastos mensuales que "carga" cada unidad vendida.<br>
                <strong class="text-slate-300">Punto de Equilibrio:</strong> cuántas unidades debes vender para no perder ni ganar.
            </p>
        </section>

        <div class="flex justify-end gap-3">
            <button type="submit"
                    class="px-8 py-3 rounded-lg bg-gradient-to-r from-emerald-500 to-cyan-500 hover:from-emerald-400 hover:to-cyan-400 font-semibold shadow-lg transition">
                💾 Calcular y Guardar
            </button>
        </div>
    </form>
</div>

<script>
    const fmt = n => '$' + (isNaN(n) ? 0 : n).toFixed(2);
    const fmtNum = n => (isNaN(n) ? 0 : n).toLocaleString('es-ES');

    function getMultiplicador() {
        const p = document.getElementById('periodo_venta').value;
        return p === 'dia' ? 30 : p === 'semana' ? 4 : 1;
    }

    function calcular() {
        const cantidadVender = parseFloat(document.getElementById('cantidad_vender').value) || 1;
        const multiplicador = getMultiplicador();
        const unidadesMes = cantidadVender * multiplicador;

        document.getElementById('equivalente-mes').textContent = fmtNum(unidadesMes);

        let gastosVarTotales = 0;
        document.querySelectorAll('.cvu-input').forEach((i) => {
            const name = i.getAttribute('name');
            if (name !== 'costo_producto_unidad') {
                gastosVarTotales += parseFloat(i.value) || 0;
            }
        });
        const costoProductoUnit = parseFloat(document.querySelector('input[name="costo_producto_unidad"]').value) || 0;

        const cvuBase = (gastosVarTotales / cantidadVender) + costoProductoUnit;

        const mermaPct = parseFloat(document.getElementById('porcentaje_mermas').value) || 0;
        const cvuConMerma = cvuBase * (1 + mermaPct / 100);

        let cfm = 0;
        document.querySelectorAll('.cfm-input').forEach(i => cfm += parseFloat(i.value) || 0);

        const cfu = unidadesMes > 0 ? cfm / unidadesMes : 0;
        const ctu = cvuConMerma + cfu;

        const margenPct = parseFloat(document.getElementById('margen').value) || 0;
        const margen = margenPct / 100;
        const pv = margen < 1 ? ctu / (1 - margen) : ctu;

        const gananciaUnitaria = pv - ctu;
        const gananciaMensual = gananciaUnitaria * unidadesMes;
        const puntoEquilibrio = gananciaUnitaria > 0 ? cfm / gananciaUnitaria : 0;

        document.getElementById('r-cvu').textContent = fmt(cvuConMerma);
        document.getElementById('r-cfm').textContent = fmt(cfm);
        document.getElementById('r-cfu').textContent = fmt(cfu);
        document.getElementById('r-ctu').textContent = fmt(ctu);
        document.getElementById('r-pv').textContent  = fmt(pv);
        document.getElementById('r-gu').textContent  = fmt(gananciaUnitaria);
        document.getElementById('r-gm').textContent  = fmt(gananciaMensual);
        document.getElementById('r-pe').textContent  = fmtNum(Math.ceil(puntoEquilibrio));
    }

    document.querySelectorAll('input[type="number"], select').forEach(i => {
        i.addEventListener('input', calcular);
        i.addEventListener('change', calcular);
    });

    calcular();
</script>

@endsection