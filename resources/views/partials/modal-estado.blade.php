<div id="estadoModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-1/2 lg:w-1/3 shadow-lg rounded-md bg-white">
        <!-- Modal Header -->
        <div class="flex justify-between items-center mb-4">
            <h3 id="modalTitle" class="text-xl font-bold text-gray-800"></h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        
        <!-- Form -->
        <form id="estadoForm">
            @csrf
            <input type="hidden" id="estado_id" name="estado_id">
            <input type="hidden" id="data_id" name="data_id">
            
            <!-- Estado de Tareas -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold mb-3 text-gray-700">Estado de Tareas</h4>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" 
                            onclick="selectTareaStatus('completado')"
                            id="btnCompletado"
                            class="tarea-btn py-2 px-4 rounded-lg border border-green-500 text-green-500 hover:bg-green-500 hover:text-white transition">
                        Completado
                    </button>
                    <button type="button" 
                            onclick="selectTareaStatus('medio')"
                            id="btnMedio"
                            class="tarea-btn py-2 px-4 rounded-lg border border-yellow-500 text-yellow-500 hover:bg-yellow-500 hover:text-white transition">
                        A Medias
                    </button>
                    <button type="button" 
                            onclick="selectTareaStatus('pendiente')"
                            id="btnPendiente"
                            class="tarea-btn py-2 px-4 rounded-lg border border-red-500 text-red-500 hover:bg-red-500 hover:text-white transition">
                        Pendiente
                    </button>
                </div>
                <input type="hidden" id="tareas_status" name="tareas_status">
            </div>
            
            <!-- Tipo de Producción -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold mb-3 text-gray-700">Tipo de Producción</h4>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" 
                            onclick="selectTipoProduccion('ganadera')"
                            id="btnGanadera"
                            class="produccion-btn py-2 px-4 rounded-lg border border-amber-900 text-amber-900 hover:bg-amber-900 hover:text-white transition">
                        Ganadera
                    </button>
                    <button type="button" 
                            onclick="selectTipoProduccion('agricultura')"
                            id="btnAgricultura"
                            class="produccion-btn py-2 px-4 rounded-lg border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white transition">
                        Agricultura
                    </button>
                </div>
                <input type="hidden" id="tipo_produccion" name="tipo_produccion">
            </div>
            
            <!-- Descripción -->
            <div class="mb-6">
                <label for="descripcion" class="block text-lg font-semibold mb-2 text-gray-700">Descripción</label>
                <textarea id="descripcion" 
                          name="descripcion" 
                          rows="4" 
                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Agregue una descripción del estado..."></textarea>
            </div>
            
            <!-- Botones -->
            <div class="flex justify-end space-x-3">
                <button type="button" 
                        onclick="closeModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                    Cancelar
                </button>
                <button type="button" 
                        onclick="saveEstadoData()"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Guardar
                </button>
                <button type="button" 
                        id="btnEliminar"
                        onclick="deleteEstadoData()"
                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 hidden">
                    Eliminar
                </button>
            </div>
        </form>
    </div>
</div>